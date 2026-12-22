<script setup>
defineProps({ message: { type: String, default: null } });
</script>

<template>
    <p v-if="message" role="alert" class="input-error mt-1.5 text-sm text-functional-red">{{ message }}</p>
</template>
