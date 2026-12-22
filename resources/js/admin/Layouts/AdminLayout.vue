<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import Toaster from '../Components/Toaster.vue';

const icons = {
    articles: 'M4 4.75A.75.75 0 0 1 4.75 4h10.5a.75.75 0 0 1 .75.75v10.5a.75.75 0 0 1-.75.75H4.75a.75.75 0 0 1-.75-.75V4.75ZM7 7.5h6M7 10h6M7 12.5h3.5',
    mcp: 'M7.5 6.5 4 10l3.5 3.5M12.5 6.5 16 10l-3.5 3.5M11 4.5l-2 11',
    users: 'M7.5 9a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5ZM3 16a4.5 4.5 0 0 1 9 0M13 9.5a2 2 0 1 0 0-4M14.5 16a3.5 3.5 0 0 0-1.75-3.03',
    settings: 'M10 12.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5ZM10 2.5v2M10 15.5v2M17.5 10h-2M4.5 10h-2M15.3 4.7l-1.4 1.4M6.1 13.9l-1.4 1.4M15.3 15.3l-1.4-1.4M6.1 6.1 4.7 4.7',
    password: 'M6 9V6.5a4 4 0 0 1 8 0V9M5 9h10v7.5H5V9ZM10 12v2',
    logout: 'M8 4H4.75a.75.75 0 0 0-.75.75v10.5c0 .41.34.75.75.75H8M12.5 13.5 16 10l-3.5-3.5M16 10H8',
};

const page = usePage();
const user = computed(() => page.props.auth.user);
const isAdmin = computed(() => user.value?.role === 'admin');
const sidebarOpen = ref(false);

const isActive = (prefix) => page.url === prefix || page.url.startsWith(`${prefix}/`) || page.url.startsWith(`${prefix}?`);

const groups = computed(() => [
    {
        label: 'Obsah',
        items: [{ label: 'Články', href: '/articles', icon: icons.articles }],
    },
    {
        label: 'AI agenti',
        items: [{ label: 'Přístup přes MCP', href: '/mcp-access', icon: icons.mcp }],
    },
    ...(isAdmin.value
        ? [{
            label: 'Administrace',
            items: [
                { label: 'Účty', href: '/users', icon: icons.users },
                { label: 'Nastavení', href: '/settings', icon: icons.settings },
            ],
        }]
        : []),
]);

const currentSection = computed(() => groups.value
    .flatMap((group) => group.items)
    .find((item) => isActive(item.href))?.label ?? (isActive('/password') ? 'Změna hesla' : ''));

const initials = computed(() => (user.value?.name ?? '')
    .split(/\s+/)
    .filter(Boolean)
    .slice(0, 2)
    .map((part) => part[0].toUpperCase())
    .join(''));

watch(() => page.url, () => {
    sidebarOpen.value = false;
});

const menuButtonClass = (active) => [
    'flex h-10 w-full items-center gap-2 overflow-hidden rounded-md p-2 text-left text-[14.5px] font-semibold outline-hidden transition-colors focus-visible:ring-2 focus-visible:ring-sidebar-primary [&>svg]:size-4 [&>svg]:shrink-0',
    active
        ? 'bg-sidebar-accent text-sidebar-primary'
        : 'text-sidebar-foreground hover:bg-sidebar-accent',
];

const logout = () => router.post('/logout');
</script>

<template>
    <div class="flex min-h-svh w-full bg-background font-sans text-foreground">
        <div
            v-if="sidebarOpen"
            class="fixed inset-0 z-30 bg-black/60 lg:hidden"
            aria-hidden="true"
            @click="sidebarOpen = false"
        />

        <aside
            id="admin-sidebar"
            class="fixed inset-y-0 left-0 z-40 flex w-64 max-w-[calc(100vw-1rem)] shrink-0 flex-col border-r border-sidebar-border bg-sidebar text-sidebar-foreground transition-transform lg:sticky lg:top-0 lg:h-svh lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            aria-label="Boční navigace"
        >
            <div class="flex min-h-14 items-center gap-2 p-2 pl-4">
                <Link href="/articles" class="inline-flex min-w-0 items-center gap-2.5 rounded-[9px] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sidebar-primary">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-[9px] bg-sidebar-accent font-mono text-sm font-bold text-sidebar-primary" aria-hidden="true">p</span>
                    <span class="truncate text-xl font-bold tracking-tight">
                        <span class="text-sidebar-primary">pekral</span>.cz
                    </span>
                </Link>
            </div>

            <nav class="flex min-h-0 flex-1 flex-col gap-2 overflow-auto" aria-label="Hlavní navigace">
                <div v-for="group in groups" :key="group.label" class="relative flex w-full min-w-0 flex-col p-2">
                    <p class="flex h-8 shrink-0 items-center rounded-md px-2 text-xs font-semibold tracking-[0.8px] text-sidebar-foreground/70 uppercase">
                        {{ group.label }}
                    </p>
                    <ul class="flex w-full min-w-0 flex-col gap-1" :aria-label="group.label">
                        <li v-for="item in group.items" :key="item.href">
                            <Link
                                :href="item.href"
                                :class="menuButtonClass(isActive(item.href))"
                                :aria-current="isActive(item.href) ? 'page' : undefined"
                            >
                                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path :d="item.icon" />
                                </svg>
                                <span class="truncate">{{ item.label }}</span>
                            </Link>
                        </li>
                    </ul>
                </div>
            </nav>

            <div class="flex flex-col gap-1 border-t border-sidebar-border p-2">
                <div class="flex items-center gap-2 p-2">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-[10px] bg-sidebar-accent text-[13px] font-bold text-sidebar-primary" aria-hidden="true">{{ initials }}</span>
                    <span class="grid min-w-0 flex-1 text-left text-sm leading-tight">
                        <span class="truncate font-semibold">{{ user?.name }}</span>
                        <span class="truncate text-xs text-sidebar-foreground/70">{{ user?.email }}</span>
                    </span>
                    <span class="rounded-full bg-sidebar-accent px-2 py-0.5 text-xs font-medium text-instrument">{{ user?.role }}</span>
                </div>
                <Link href="/password" :class="menuButtonClass(isActive('/password'))" :aria-current="isActive('/password') ? 'page' : undefined">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path :d="icons.password" />
                    </svg>
                    <span>Změna hesla</span>
                </Link>
                <button type="button" :class="menuButtonClass(false)" @click="logout">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path :d="icons.logout" />
                    </svg>
                    <span>Odhlásit se</span>
                </button>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b border-border bg-background/95 px-4 backdrop-blur md:px-9">
                <button
                    type="button"
                    class="flex size-11 shrink-0 items-center justify-center rounded-md text-muted-foreground hover:bg-muted hover:text-foreground lg:hidden"
                    aria-controls="admin-sidebar"
                    :aria-expanded="sidebarOpen"
                    @click="sidebarOpen = !sidebarOpen"
                >
                    <span class="sr-only">Otevřít menu</span>
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round" />
                    </svg>
                </button>
                <span class="min-w-0 flex-1 truncate font-medium">{{ currentSection }}</span>
            </header>

            <main id="admin-main" class="box-border flex min-w-0 flex-1 flex-col gap-5 px-4 pt-5 pb-10 md:px-6 lg:gap-6 lg:px-9 lg:pt-7">
                <slot />
            </main>

            <footer class="border-t border-border px-4 py-4 text-xs text-muted-foreground md:px-6 lg:px-9">
                pekral.cz admin
            </footer>
        </div>

        <Toaster />
    </div>
</template>
