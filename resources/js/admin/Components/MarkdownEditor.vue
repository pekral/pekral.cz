<script setup>
import { defaultKeymap, history, historyKeymap, indentWithTab } from '@codemirror/commands';
import { markdown } from '@codemirror/lang-markdown';
import { HighlightStyle, syntaxHighlighting } from '@codemirror/language';
import { EditorState } from '@codemirror/state';
import { EditorView, keymap, placeholder } from '@codemirror/view';
import { tags } from '@lezer/highlight';
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';

const model = defineModel({ type: String, default: '' });
const props = defineProps({
    id: { type: String, required: true },
    invalid: { type: Boolean, default: false },
});

const host = ref(null);
const mode = ref('write');
const previewHtml = ref('');
const previewState = ref('idle');
let view = null;

const highlight = HighlightStyle.define([
    { tag: tags.heading, fontWeight: '700', color: 'var(--color-primary)' },
    { tag: tags.strong, fontWeight: '700' },
    { tag: tags.emphasis, fontStyle: 'italic' },
    { tag: tags.link, color: 'var(--color-instrument)', textDecoration: 'underline' },
    { tag: tags.url, color: 'var(--color-muted-foreground)' },
    { tag: tags.monospace, color: 'var(--color-instrument)' },
    { tag: tags.quote, color: 'var(--color-muted-foreground)', fontStyle: 'italic' },
    { tag: [tags.processingInstruction, tags.meta], color: 'var(--color-muted-foreground)' },
]);

const nonce = document.querySelector('meta[name="csp-nonce"]')?.content ?? '';

onMounted(() => {
    view = new EditorView({
        parent: host.value,
        state: EditorState.create({
            doc: model.value,
            extensions: [
                EditorView.cspNonce.of(nonce),
                history(),
                keymap.of([...defaultKeymap, ...historyKeymap, indentWithTab]),
                markdown(),
                syntaxHighlighting(highlight),
                EditorView.lineWrapping,
                placeholder('## Nadpis sekce\n\nText článku…'),
                EditorView.contentAttributes.of({ id: props.id, 'aria-labelledby': `${props.id}-label`, 'aria-multiline': 'true', spellcheck: 'true', lang: 'cs' }),
                EditorView.updateListener.of((update) => {
                    if (update.docChanged) {
                        model.value = update.state.doc.toString();
                    }
                }),
            ],
        }),
    });
});

onBeforeUnmount(() => view?.destroy());

watch(model, (value) => {
    if (view && value !== view.state.doc.toString()) {
        view.dispatch({ changes: { from: 0, to: view.state.doc.length, insert: value } });
    }
});

const wrap = (before, after = before, fallback = 'text') => {
    const { from, to } = view.state.selection.main;
    const selected = view.state.sliceDoc(from, to) || fallback;

    view.dispatch({
        changes: { from, to, insert: `${before}${selected}${after}` },
        selection: { anchor: from + before.length, head: from + before.length + selected.length },
    });
    view.focus();
};

const prefixLines = (prefix) => {
    const { from, to } = view.state.selection.main;
    const firstLine = view.state.doc.lineAt(from).number;
    const lastLine = view.state.doc.lineAt(to).number;
    const changes = [];

    for (let number = firstLine; number <= lastLine; number++) {
        changes.push({ from: view.state.doc.line(number).from, insert: prefix });
    }

    const changeSet = view.state.changes(changes);

    view.dispatch({ changes: changeSet, selection: view.state.selection.map(changeSet, 1) });
    view.focus();
};

const tools = [
    { label: 'H2', title: 'Nadpis sekce', run: () => prefixLines('## ') },
    { label: 'H3', title: 'Podnadpis', run: () => prefixLines('### ') },
    { label: 'B', title: 'Tučně', run: () => wrap('**') },
    { label: 'I', title: 'Kurzíva', run: () => wrap('_') },
    { label: 'Odkaz', title: 'Odkaz', run: () => wrap('[', '](https://)', 'text odkazu') },
    { label: '• Seznam', title: 'Odrážky', run: () => prefixLines('- ') },
    { label: '❝', title: 'Citace', run: () => prefixLines('> ') },
    { label: '</>', title: 'Kód', run: () => wrap('`') },
];

const xsrfToken = () => decodeURIComponent(document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]+)/)?.[1] ?? '');

const showPreview = async () => {
    mode.value = 'preview';
    previewState.value = 'loading';

    try {
        const response = await fetch('/articles/preview', {
            method: 'POST',
            headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-XSRF-TOKEN': xsrfToken() },
            body: JSON.stringify({ markdown: model.value }),
        });

        if (!response.ok) {
            throw new Error(String(response.status));
        }

        previewHtml.value = (await response.json()).html;
        previewState.value = 'ready';
    } catch {
        previewState.value = 'error';
    }
};
</script>

<template>
    <div class="markdown-editor" :class="{ 'markdown-editor-invalid': invalid }">
        <div class="flex flex-wrap items-center gap-1 border-b border-border px-2 py-1.5">
            <button type="button" class="md-tab" :class="{ 'md-tab-active': mode === 'write' }" @click="mode = 'write'">Psaní</button>
            <button type="button" class="md-tab" :class="{ 'md-tab-active': mode === 'preview' }" @click="showPreview">Náhled</button>
            <div v-show="mode === 'write'" class="ml-auto flex flex-wrap gap-1" role="toolbar" aria-label="Formátování textu">
                <button v-for="tool in tools" :key="tool.label" type="button" class="md-tool" :title="tool.title" :aria-label="tool.title" @click="tool.run">
                    {{ tool.label }}
                </button>
            </div>
        </div>
        <div v-show="mode === 'write'" ref="host" class="md-host" />
        <div v-if="mode === 'preview'" class="md-preview" aria-live="polite">
            <p v-if="previewState === 'loading'" class="text-sm text-muted-foreground">Načítám náhled…</p>
            <p v-else-if="previewState === 'error'" class="text-sm text-functional-red">Náhled se nepodařilo načíst. Zkus to prosím znovu.</p>
            <p v-else-if="previewHtml === ''" class="text-sm text-muted-foreground">Zatím tu není žádný text.</p>
            <div v-else v-html="previewHtml" />
        </div>
    </div>
</template>
