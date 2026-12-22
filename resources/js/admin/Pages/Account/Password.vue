<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import InputError from '../../Components/InputError.vue';

const form = useForm({ current_password: '', password: '', password_confirmation: '' });

const submit = () => form.put('/password', { onFinish: () => form.reset() });
</script>

<template>
    <Head title="Heslo" />
    <h1 class="mb-6 text-2xl font-semibold">Změna hesla</h1>
    <form class="panel max-w-md space-y-5" @submit.prevent="submit">
        <div>
            <label class="label" for="current_password">Současné heslo</label>
            <input id="current_password" v-model="form.current_password" class="field" type="password" autocomplete="current-password" required>
            <InputError :message="form.errors.current_password" />
        </div>
        <div>
            <label class="label" for="password">Nové heslo</label>
            <input id="password" v-model="form.password" class="field" type="password" autocomplete="new-password" required>
            <p class="mt-1 text-xs text-muted-foreground">Aspoň 12 znaků: malá i velká písmena, číslo a symbol.</p>
            <InputError :message="form.errors.password" />
        </div>
        <div>
            <label class="label" for="password_confirmation">Nové heslo znovu</label>
            <input id="password_confirmation" v-model="form.password_confirmation" class="field" type="password" autocomplete="new-password" required>
        </div>
        <button type="submit" class="btn-primary" :disabled="form.processing">Změnit heslo</button>
    </form>
</template>
