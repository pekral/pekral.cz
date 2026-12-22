<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AuthCard from '../../Components/AuthCard.vue';
import InputError from '../../Components/InputError.vue';

const form = useForm({ email: '', password: '' });

const submit = () => form.post('/login', { onFinish: () => form.reset('password') });
</script>

<template>
    <Head title="Přihlášení" />
    <AuthCard title="Přihlášení">
        <form class="space-y-4" @submit.prevent="submit">
            <div>
                <label class="label" for="email">E-mail</label>
                <input id="email" v-model="form.email" class="field" type="email" autocomplete="username" required autofocus>
                <InputError :message="form.errors.email" />
            </div>
            <div>
                <label class="label" for="password">Heslo</label>
                <input id="password" v-model="form.password" class="field" type="password" autocomplete="current-password" required>
                <InputError :message="form.errors.password" />
            </div>
            <button type="submit" class="btn-primary w-full" :disabled="form.processing">Přihlásit</button>
        </form>
    </AuthCard>
</template>
