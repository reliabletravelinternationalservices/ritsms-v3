<script setup lang="ts">
defineProps<{
    title: string,
    subTitle?: string
    required?: boolean
    optional?: boolean
}>()
</script>

<template>
    <label class="block text-xs font-medium leading-6 text-muted-foreground space-x-1 font-roboto">
        <span>{{ title }}</span>
        <span v-if="subTitle" class="text-zinc-400">({{ subTitle }})</span>
        <span v-if="required && !optional" class="text-red-600">*</span>
        <span v-if="optional" class="text-zinc-400">(Optional)</span>
    </label>
</template>