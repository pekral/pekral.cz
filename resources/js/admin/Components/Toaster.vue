<script setup>
import { router, usePage } from '@inertiajs/vue3';
import { onBeforeUnmount, onMounted, ref } from 'vue';

const TOAST_DURATION_MS = 8000;
const VALIDATION_ERROR_MESSAGE = 'Formulář obsahuje chyby. Zkontrolujte zvýrazněná pole.';
const NETWORK_ERROR_MESSAGE = 'Spojení se serverem se nepovedlo. Zkontrolujte připojení a zkuste to znovu.';

const statusMessages = {
    'article-created': 'Článek je vytvořený.',
    'article-saved': 'Změny jsou uložené.',
    'article-deleted': 'Článek je smazaný.',
    'user-created': 'Účet je vytvořený. Při prvním přihlášení si uživatel nastaví dvoufázové ověření.',
    'user-updated': 'Role je změněná.',
    'user-deleted': 'Účet je smazaný.',
    'mcp-token-revoked': 'Token je zneplatněný.',
    'password-updated': 'Heslo je změněné.',
    'settings-updated': 'Nastavení je uložené.',
};

const toast = ref(null);
let sequence = 0;
let timer = null;
let remainingMs = 0;
let startedAt = 0;

const clearTimer = () => {
    clearTimeout(timer);
    timer = null;
};

const startTimer = () => {
    clearTimer();
    startedAt = Date.now();
    timer = setTimeout(() => {
        toast.value = null;
    }, remainingMs);
};

const show = (type, message) => {
    sequence += 1;
    toast.value = { id: sequence, type, message };
    remainingMs = TOAST_DURATION_MS;
    startTimer();
};

const pause = () => {
    if (timer === null) {
        return;
    }

    clearTimer();
    remainingMs -= Date.now() - startedAt;
};

const dismiss = () => {
    clearTimer();
    toast.value = null;
};

const showStatus = (status) => {
    const message = statusMessages[status];

    if (message) {
        show('success', message);
    }

    return Boolean(message);
};

const page = usePage();
const listeners = [];

onMounted(() => {
    showStatus(page.props.flash?.status);

    listeners.push(
        router.on('success', (event) => showStatus(event.detail.page.props.flash?.status)),
        router.on('error', () => show('error', VALIDATION_ERROR_MESSAGE)),
        router.on('networkError', () => show('error', NETWORK_ERROR_MESSAGE)),
    );
});

onBeforeUnmount(() => {
    clearTimer();
    listeners.forEach((removeListener) => removeListener());
});
</script>

<template>
    <div class="pointer-events-none fixed inset-x-0 bottom-6 z-50 flex justify-center px-4" aria-live="polite">
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="translate-y-2 opacity-0"
            leave-active-class="transition duration-150 ease-in"
            leave-to-class="translate-y-2 opacity-0"
        >
            <div
                v-if="toast"
                :key="toast.id"
                :role="toast.type === 'error' ? 'alert' : 'status'"
                class="toast pointer-events-auto relative flex w-full max-w-[356px] items-start gap-2.5 rounded-lg border p-4 pr-10 text-[13px] leading-snug shadow-card"
                :class="{
                    'toast-success border-functional-green/40 bg-card-elevated text-foreground': toast.type === 'success',
                    'toast-error border-functional-red/40 bg-card-elevated text-foreground': toast.type === 'error',
                }"
                @mouseenter="pause"
                @mouseleave="startTimer"
            >
                <svg
                    class="mt-px size-4 shrink-0"
                    :class="toast.type === 'error' ? 'text-functional-red' : 'text-functional-green'"
                    viewBox="0 0 20 20"
                    fill="currentColor"
                    aria-hidden="true"
                >
                    <path
                        v-if="toast.type === 'error'"
                        fill-rule="evenodd"
                        d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"
                        clip-rule="evenodd"
                    />
                    <path
                        v-else
                        fill-rule="evenodd"
                        d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z"
                        clip-rule="evenodd"
                    />
                </svg>
                <p class="min-w-0 flex-1 font-medium">{{ toast.message }}</p>
                <button
                    type="button"
                    class="absolute top-2 right-2 flex size-6 items-center justify-center rounded-md border border-border bg-card text-muted-foreground hover:bg-muted hover:text-foreground"
                    aria-label="Zavřít upozornění"
                    @click="dismiss"
                >
                    <svg class="size-3" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="m3 3 6 6M9 3 3 9" stroke-linecap="round" />
                    </svg>
                </button>
            </div>
        </Transition>
    </div>
</template>
