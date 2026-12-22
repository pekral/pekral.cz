<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AuthCard from '../../Components/AuthCard.vue';
import InputError from '../../Components/InputError.vue';

const useRecoveryCode = ref(false);
const form = useForm({ code: '', recovery_code: '' });

const toggle = () => {
    useRecoveryCode.value = !useRecoveryCode.value;
    form.reset();
    form.clearErrors();
};

const submit = () => form.post('/two-factor-challenge');
</script>

<template>
    <Head title="Dvoufázové ověření" />
    <AuthCard title="Dvoufázové ověření">
        <form class="space-y-4" @submit.prevent="submit">
            <div v-if="!useRecoveryCode">
                <label class="label" for="code">Kód z autentizační aplikace</label>
                <input id="code" v-model="form.code" class="field font-mono tracking-widest" inputmode="numeric" autocomplete="one-time-code" maxlength="6" required autofocus>
                <InputError :message="form.errors.code" />
            </div>
            <div v-else>
                <label class="label" for="recovery_code">Záložní kód</label>
                <input id="recovery_code" v-model="form.recovery_code" class="field font-mono" autocomplete="off" required autofocus>
                <InputError :message="form.errors.recovery_code" />
            </div>
            <button type="submit" class="btn-primary w-full" :disabled="form.processing">Ověřit</button>
            <button type="button" class="w-full text-sm text-muted-foreground hover:text-foreground" @click="toggle">
                {{ useRecoveryCode ? 'Použít kód z aplikace' : 'Použít záložní kód' }}
            </button>
        </form>
    </AuthCard>
</template>
