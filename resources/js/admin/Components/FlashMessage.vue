<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const messages = {
    'article-created': 'Článek je vytvořený.',
    'article-saved': 'Změny jsou uložené.',
    'article-deleted': 'Článek je smazaný.',
    'user-created': 'Účet je vytvořený. Při prvním přihlášení si uživatel nastaví dvoufázové ověření.',
    'user-updated': 'Role je změněná.',
    'user-deleted': 'Účet je smazaný.',
    'mcp-token-revoked': 'Token je zneplatněný.',
    'password-updated': 'Heslo je změněné.',
};

const page = usePage();
const message = computed(() => messages[page.props.flash?.status] ?? null);
</script>

<template>
    <p
        v-if="message"
        role="status"
        class="mb-6 rounded-lg border border-functional-green/40 bg-functional-green/10 px-4 py-3 text-sm text-functional-green"
    >
        {{ message }}
    </p>
</template>
