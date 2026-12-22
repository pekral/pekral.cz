<script setup>
defineProps({ title: { type: String, required: true } });
</script>

<template>
    <div class="flex min-h-screen items-center justify-center px-6">
        <div class="panel w-full max-w-sm">
            <p class="font-mono text-xs text-primary">pekral.cz / admin</p>
            <h1 class="mt-2 mb-6 text-xl font-semibold">{{ title }}</h1>
            <slot />
        </div>
    </div>
</template>
