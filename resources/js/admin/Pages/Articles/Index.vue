<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({ articles: { type: Array, required: true } });
</script>

<template>
    <Head title="Články" />
    <div class="mb-6 flex items-center justify-between gap-4">
        <h1 class="text-2xl font-semibold">Články</h1>
        <Link href="/articles/create" class="btn-primary">Nový článek</Link>
    </div>

    <p v-if="articles.length === 0" class="panel text-sm text-muted-foreground">Zatím tu není žádný článek.</p>

    <ul v-else class="divide-y divide-border overflow-hidden rounded-[var(--radius-panel)] border border-border bg-card">
        <li v-for="article in articles" :key="article.id">
            <Link :href="`/articles/${article.id}/edit`" class="flex items-center gap-4 px-5 py-4 hover:bg-card-elevated">
                <span class="min-w-0 flex-1">
                    <span class="block truncate font-medium">{{ article.title }}</span>
                    <span class="block truncate font-mono text-xs text-muted-foreground">/blog/{{ article.slug }}</span>
                </span>
                <span class="shrink-0 font-mono text-xs text-muted-foreground">{{ article.publishedDate }}</span>
                <span
                    class="shrink-0 rounded-full px-2.5 py-0.5 text-xs font-medium"
                    :class="article.published ? 'bg-functional-green/15 text-functional-green' : 'bg-muted text-muted-foreground'"
                >
                    {{ article.published ? 'Publikováno' : 'Koncept' }}
                </span>
            </Link>
        </li>
    </ul>
</template>
