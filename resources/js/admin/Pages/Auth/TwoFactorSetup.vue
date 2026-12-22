<script setup>
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AuthCard from '../../Components/AuthCard.vue';
import InputError from '../../Components/InputError.vue';

defineProps({
    step: { type: String, required: true },
    qrCodeSvg: { type: String, default: null },
    secretKey: { type: String, default: null },
    recoveryCodes: { type: Array, default: () => [] },
});

const enable = () => router.post('/two-factor/enable');
const form = useForm({ code: '' });
const confirm = () => form.post('/two-factor/confirm', { errorBag: 'confirmTwoFactorAuthentication' });
const logout = () => router.post('/logout');
</script>

<template>
    <Head title="Nastavení dvoufázového ověření" />
    <AuthCard title="Dvoufázové ověření">
        <div v-if="step === 'enable'" class="space-y-4 text-sm">
            <p class="text-muted-foreground">Admin vyžaduje dvoufázové ověření. Budeš potřebovat autentizační aplikaci (např. 1Password, Authy nebo Google Authenticator).</p>
            <button type="button" class="btn-primary w-full" @click="enable">Začít nastavení</button>
            <button type="button" class="w-full text-muted-foreground hover:text-foreground" @click="logout">Odhlásit</button>
        </div>

        <form v-else-if="step === 'confirm'" class="space-y-4 text-sm" @submit.prevent="confirm">
            <p class="text-muted-foreground">Naskenuj QR kód v autentizační aplikaci a opiš šestimístný kód.</p>
            <!-- The SVG is generated server-side by Fortify from the user's own secret. -->
            <div class="rounded-lg bg-white p-3 [&_svg]:mx-auto" v-html="qrCodeSvg" />
            <p class="break-all font-mono text-xs text-muted-foreground">Klíč pro ruční zadání: {{ secretKey }}</p>
            <div>
                <label class="label" for="code">Kód z aplikace</label>
                <input id="code" v-model="form.code" class="field font-mono tracking-widest" inputmode="numeric" autocomplete="one-time-code" maxlength="6" required autofocus>
                <InputError :message="form.errors.code" />
            </div>
            <button type="submit" class="btn-primary w-full" :disabled="form.processing">Potvrdit</button>
        </form>

        <div v-else class="space-y-4 text-sm">
            <p class="text-muted-foreground">Hotovo. Ulož si záložní kódy na bezpečné místo. Každý jde použít jen jednou, když nebudeš mít u sebe telefon. Znovu se nezobrazí.</p>
            <ul class="grid grid-cols-2 gap-2 rounded-lg bg-background p-3 font-mono text-xs">
                <li v-for="code in recoveryCodes" :key="code">{{ code }}</li>
            </ul>
            <Link href="/articles" class="btn-primary w-full">Pokračovat do adminu</Link>
        </div>
    </AuthCard>
</template>
