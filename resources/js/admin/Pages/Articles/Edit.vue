<script setup>
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import InputError from '../../Components/InputError.vue';
import MarkdownEditor from '../../Components/MarkdownEditor.vue';

const props = defineProps({ article: { type: Object, default: null } });

const isNew = computed(() => props.article === null);
const today = new Date().toISOString().slice(0, 10);

const form = useForm({
    title: props.article?.title ?? '',
    slug: props.article?.slug ?? '',
    description: props.article?.description ?? '',
    markdown: props.article?.markdown ?? '',
    published_date: props.article?.publishedDate ?? today,
    published: props.article?.published ?? false,
    image: null,
    remove_image: false,
});

const slugify = (value) => value
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '')
    .slice(0, 120);

const fillSlug = () => {
    if (isNew.value && form.slug === '') {
        form.slug = slugify(form.title);
    }
};

const pickImage = (event) => {
    form.image = event.target.files[0] ?? null;
    form.remove_image = false;
};

const submit = () => {
    if (isNew.value) {
        form.post('/articles', { forceFormData: true });

        return;
    }

    form.transform((data) => ({ ...data, _method: 'put' }))
        .post(`/articles/${props.article.id}`, { forceFormData: true, preserveScroll: true });
};

const destroy = () => {
    if (window.confirm('Opravdu smazat tento článek? Tohle nejde vrátit.')) {
        router.delete(`/articles/${props.article.id}`);
    }
};
</script>

<template>
    <Head :title="isNew ? 'Nový článek' : article.title" />
    <div class="mb-6 flex flex-wrap items-center gap-4">
        <Link href="/articles" class="text-sm text-muted-foreground hover:text-foreground">← Články</Link>
        <h1 class="text-2xl font-semibold">{{ isNew ? 'Nový článek' : 'Upravit článek' }}</h1>
        <a v-if="article?.publicUrl" :href="article.publicUrl" target="_blank" rel="noopener" class="ml-auto text-sm text-instrument hover:underline">Zobrazit na webu ↗</a>
    </div>

    <form class="space-y-6" @submit.prevent="submit">
        <section class="panel space-y-5">
            <div>
                <label class="label" for="title">Titulek</label>
                <input id="title" v-model="form.title" class="field field-wide" maxlength="200" required @blur="fillSlug">
                <InputError :message="form.errors.title" />
            </div>
            <div class="grid gap-5 sm:grid-cols-[1fr_auto]">
                <div>
                    <label class="label" for="slug">Adresa (slug)</label>
                    <input id="slug" v-model="form.slug" class="field font-mono" maxlength="120" required pattern="[a-z0-9]+(-[a-z0-9]+)*">
                    <InputError :message="form.errors.slug" />
                </div>
                <div>
                    <label class="label" for="published_date">Datum</label>
                    <input id="published_date" v-model="form.published_date" class="field" type="date" required>
                    <InputError :message="form.errors.published_date" />
                </div>
            </div>
            <div>
                <label class="label" for="description">Perex</label>
                <textarea id="description" v-model="form.description" class="field" rows="3" maxlength="500" required />
                <InputError :message="form.errors.description" />
            </div>
        </section>

        <section class="panel">
            <label id="markdown-label" class="label" for="markdown">Text článku (Markdown, bez nadpisu H1)</label>
            <MarkdownEditor id="markdown" v-model="form.markdown" :invalid="Boolean(form.errors.markdown)" />
            <InputError :message="form.errors.markdown" />
        </section>

        <section class="panel space-y-4">
            <h2 class="text-sm font-semibold">Obrázek</h2>
            <img v-if="article?.imageUrl && !form.remove_image" :src="article.imageUrl" alt="" class="max-h-56 rounded-lg border border-border">
            <input class="block text-sm text-muted-foreground file:mr-3 file:rounded-lg file:border-0 file:bg-muted file:px-3 file:py-2 file:text-foreground" type="file" accept="image/jpeg" @change="pickImage">
            <p class="text-xs text-muted-foreground">Jen JPG, nejvýš 5 MB.</p>
            <label v-if="article?.imageUrl" class="flex items-center gap-2 text-sm">
                <input v-model="form.remove_image" type="checkbox" class="accent-primary">
                Odebrat obrázek
            </label>
            <InputError :message="form.errors.image" />
        </section>

        <div class="flex flex-wrap items-center gap-4">
            <label class="flex items-center gap-2 text-sm">
                <input v-model="form.published" type="checkbox" class="accent-primary">
                Publikovat na webu
            </label>
            <button v-if="!isNew" type="button" class="btn-danger ml-auto" @click="destroy">Smazat</button>
            <button type="submit" class="btn-primary" :class="{ 'ml-auto': isNew }" :disabled="form.processing">
                {{ isNew ? 'Vytvořit' : 'Uložit' }}
            </button>
        </div>
    </form>
</template>
