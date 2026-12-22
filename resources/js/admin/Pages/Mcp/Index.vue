<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import InputError from '../../Components/InputError.vue';

const props = defineProps({
    endpoint: { type: String, required: true },
    abilities: { type: Array, required: true },
    tokens: { type: Array, required: true },
    newToken: { type: String, default: null },
});

const form = useForm({ name: '' });
const create = () => form.post('/mcp-access', { onSuccess: () => form.reset() });
const revoke = (token) => {
    if (window.confirm(`Zneplatnit token „${token.name}“? Agent, který ho používá, ztratí přístup.`)) {
        router.delete(`/mcp-access/${token.id}`, { preserveScroll: true });
    }
};

const token = computed(() => props.newToken ?? '<TVŮJ_TOKEN>');
const abilityLabel = { 'articles:manage': 'správa článků', 'users:manage': 'správa účtů', 'settings:manage': 'nastavení adminu' };

const clients = computed(() => [
    {
        name: 'Claude Code',
        snippet: `claude mcp add --transport http pekral-admin ${props.endpoint} \\\n  --header "Authorization: Bearer ${token.value}"`,
    },
    {
        name: 'Codex (~/.codex/config.toml)',
        snippet: `[mcp_servers.pekral-admin]\nurl = "${props.endpoint}"\nbearer_token_env_var = "PEKRAL_ADMIN_MCP_TOKEN"\n\n# a v shellu: export PEKRAL_ADMIN_MCP_TOKEN="${token.value}"`,
    },
    {
        name: 'Claude Desktop (claude_desktop_config.json)',
        snippet: JSON.stringify({
            mcpServers: {
                'pekral-admin': {
                    command: 'npx',
                    args: ['-y', 'mcp-remote', props.endpoint, '--header', 'Authorization:${AUTH_HEADER}'],
                    env: { AUTH_HEADER: `Bearer ${token.value}` },
                },
            },
        }, null, 2),
    },
]);

const copied = ref(null);
const copy = async (text, key) => {
    await navigator.clipboard.writeText(text);
    copied.value = key;
};
</script>

<template>
    <Head title="AI agenti (MCP)" />
    <h1 class="mb-2 text-2xl font-semibold">AI agenti (MCP)</h1>
    <p class="mb-6 max-w-2xl text-sm text-muted-foreground">
        Admin jde ovládat přes MCP z Claude Code, Codexu nebo Claude Desktopu. Token patří tvému účtu a smí jen to, co tvoje role:
        <span class="text-foreground">{{ abilities.map((ability) => abilityLabel[ability] ?? ability).join(', ') }}</span>.
    </p>

    <section v-if="newToken" class="panel mb-6 border-primary/50">
        <h2 class="mb-2 font-semibold text-primary">Nový token</h2>
        <p class="mb-3 text-sm text-muted-foreground">Zkopíruj si ho teď. Znovu ho neuvidíš.</p>
        <div class="flex gap-2">
            <code class="field flex-1 overflow-x-auto font-mono text-xs">{{ newToken }}</code>
            <button type="button" class="btn-ghost" @click="copy(newToken, 'token')">{{ copied === 'token' ? 'Zkopírováno' : 'Kopírovat' }}</button>
        </div>
    </section>

    <section class="panel mb-6">
        <h2 class="mb-1 font-semibold">Endpoint</h2>
        <code class="font-mono text-sm text-instrument">{{ endpoint }}</code>
    </section>

    <section class="mb-6 space-y-4">
        <div v-for="client in clients" :key="client.name" class="panel">
            <div class="mb-2 flex items-center justify-between gap-4">
                <h2 class="font-semibold">{{ client.name }}</h2>
                <button type="button" class="btn-ghost px-3 py-1.5" @click="copy(client.snippet, client.name)">{{ copied === client.name ? 'Zkopírováno' : 'Kopírovat' }}</button>
            </div>
            <pre class="overflow-x-auto rounded-lg bg-background p-3 font-mono text-xs leading-relaxed text-muted-foreground">{{ client.snippet }}</pre>
        </div>
    </section>

    <section class="panel space-y-5">
        <h2 class="font-semibold">Tokeny</h2>
        <ul v-if="tokens.length" class="divide-y divide-border">
            <li v-for="item in tokens" :key="item.id" class="flex flex-wrap items-center gap-4 py-3 text-sm">
                <span class="flex-1 font-medium">{{ item.name }}</span>
                <span class="text-xs text-muted-foreground">naposledy: {{ item.lastUsedAt ?? 'nikdy' }}</span>
                <span class="text-xs text-muted-foreground">platí do: {{ item.expiresAt ?? '—' }}</span>
                <button type="button" class="btn-danger px-3 py-1.5" @click="revoke(item)">Zneplatnit</button>
            </li>
        </ul>
        <p v-else class="text-sm text-muted-foreground">Zatím nemáš žádný token.</p>

        <form class="flex flex-wrap items-end gap-3" @submit.prevent="create">
            <div class="flex-1">
                <label class="label" for="token-name">Název nového tokenu</label>
                <input id="token-name" v-model="form.name" class="field" placeholder="např. Claude Code na notebooku" maxlength="60" required>
                <InputError :message="form.errors.name" />
            </div>
            <button type="submit" class="btn-primary" :disabled="form.processing">Vytvořit token</button>
        </form>
    </section>
</template>
