<script setup>
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import InputError from '../../Components/InputError.vue';

defineProps({
    users: { type: Array, required: true },
    roles: { type: Array, required: true },
});

const page = usePage();
const form = useForm({ name: '', email: '', password: '', role: 'editor' });

const create = () => form.post('/users', { onSuccess: () => form.reset() });
const changeRole = (user, role) => router.put(`/users/${user.id}`, { role }, { preserveScroll: true });
const destroy = (user) => {
    if (window.confirm(`Opravdu smazat účet ${user.email}? Zneplatní se i jeho tokeny pro AI agenty.`)) {
        router.delete(`/users/${user.id}`, { preserveScroll: true });
    }
};

const roleLabel = { admin: 'Admin: články i nastavení', editor: 'Editor: jen články' };
</script>

<template>
    <Head title="Účty" />
    <h1 class="mb-6 text-2xl font-semibold">Účty</h1>

    <InputError :message="page.props.errors.role ?? page.props.errors.user" />

    <ul class="mb-8 divide-y divide-border overflow-hidden rounded-[var(--radius-panel)] border border-border bg-card">
        <li v-for="user in users" :key="user.id" class="flex flex-wrap items-center gap-4 px-5 py-4">
            <span class="min-w-0 flex-1">
                <span class="block font-medium">{{ user.name }}</span>
                <span class="block text-sm text-muted-foreground">{{ user.email }}</span>
            </span>
            <span class="text-xs" :class="user.twoFactorConfirmed ? 'text-functional-green' : 'text-muted-foreground'">
                {{ user.twoFactorConfirmed ? '2FA nastavené' : '2FA čeká na první přihlášení' }}
            </span>
            <template v-if="user.email !== page.props.auth.user.email">
                <select class="field w-auto" :value="user.role" :aria-label="`Role účtu ${user.email}`" @change="changeRole(user, $event.target.value)">
                    <option v-for="role in roles" :key="role" :value="role">{{ roleLabel[role] }}</option>
                </select>
                <button type="button" class="btn-danger" @click="destroy(user)">Smazat</button>
            </template>
            <span v-else class="font-mono text-xs text-instrument">to jsi ty · {{ user.role }}</span>
        </li>
    </ul>

    <form class="panel space-y-5" @submit.prevent="create">
        <h2 class="font-semibold">Nový účet</h2>
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="label" for="name">Jméno</label>
                <input id="name" v-model="form.name" class="field" required maxlength="120">
                <InputError :message="form.errors.name" />
            </div>
            <div>
                <label class="label" for="email">E-mail</label>
                <input id="email" v-model="form.email" class="field" type="email" required autocomplete="off">
                <InputError :message="form.errors.email" />
            </div>
            <div>
                <label class="label" for="password">Počáteční heslo</label>
                <input id="password" v-model="form.password" class="field" type="password" required autocomplete="new-password">
                <p class="mt-1 text-xs text-muted-foreground">Aspoň 12 znaků: malá i velká písmena, číslo a symbol.</p>
                <InputError :message="form.errors.password" />
            </div>
            <div>
                <label class="label" for="role">Role</label>
                <select id="role" v-model="form.role" class="field">
                    <option v-for="role in roles" :key="role" :value="role">{{ roleLabel[role] }}</option>
                </select>
                <InputError :message="form.errors.role" />
            </div>
        </div>
        <button type="submit" class="btn-primary" :disabled="form.processing">Vytvořit účet</button>
    </form>
</template>
