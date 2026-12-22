<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import FlashMessage from '../Components/FlashMessage.vue';

const page = usePage();
const user = computed(() => page.props.auth.user);

const navigation = computed(() => [
    { label: 'Články', href: '/articles', active: page.url.startsWith('/articles') },
    { label: 'AI agenti (MCP)', href: '/mcp-access', active: page.url.startsWith('/mcp-access') },
    ...(user.value?.role === 'admin'
        ? [{ label: 'Účty', href: '/users', active: page.url.startsWith('/users') }]
        : []),
    { label: 'Heslo', href: '/password', active: page.url.startsWith('/password') },
]);

const logout = () => router.post('/logout');
</script>

<template>
    <div class="min-h-screen">
        <header class="border-b border-border bg-card">
            <div class="mx-auto flex max-w-5xl flex-wrap items-center gap-x-6 gap-y-3 px-6 py-4">
                <Link href="/articles" class="font-mono text-sm font-semibold text-primary">pekral.cz / admin</Link>
                <nav class="flex flex-wrap gap-1" aria-label="Hlavní navigace">
                    <Link
                        v-for="item in navigation"
                        :key="item.href"
                        :href="item.href"
                        class="rounded-lg px-3 py-1.5 text-sm"
                        :class="item.active ? 'bg-muted text-foreground' : 'text-muted-foreground hover:text-foreground'"
                        :aria-current="item.active ? 'page' : undefined"
                    >
                        {{ item.label }}
                    </Link>
                </nav>
                <div class="ml-auto flex items-center gap-3 text-sm text-muted-foreground">
                    <span>{{ user?.name }} <span class="font-mono text-xs text-instrument">{{ user?.role }}</span></span>
                    <button type="button" class="btn-ghost px-3 py-1.5" @click="logout">Odhlásit</button>
                </div>
            </div>
        </header>
        <main class="mx-auto max-w-5xl px-6 py-8">
            <FlashMessage />
            <slot />
        </main>
    </div>
</template>
