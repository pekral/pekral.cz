<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import InputError from '../../Components/InputError.vue';

const props = defineProps({
    settings: { type: Object, required: true },
});

const form = useForm({ login_lifetime_hours: props.settings.login_lifetime_hours });

const submit = () => form.put('/settings', { preserveScroll: true });
</script>

<template>
    <Head title="Nastavení" />
    <h1 class="mb-6 text-2xl font-semibold">Nastavení</h1>
    <form class="panel max-w-md space-y-5" @submit.prevent="submit">
        <div>
            <label class="label" for="login_lifetime_hours">Platnost přihlášení (hodiny)</label>
            <input id="login_lifetime_hours" v-model.number="form.login_lifetime_hours" class="field" type="number" min="1" max="24" step="1" required>
            <p class="mt-1 text-xs text-muted-foreground">Po této době od přihlášení s dvoufázovým ověřením admin odhlásí a je potřeba se přihlásit znovu. 1 až 24 hodin.</p>
            <InputError :message="form.errors.login_lifetime_hours" />
        </div>
        <button type="submit" class="btn-primary" :disabled="form.processing">Uložit</button>
    </form>
</template>
