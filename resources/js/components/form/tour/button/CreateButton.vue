<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue'
import { Loader2, Save } from '@lucide/vue';
import { computed } from 'vue';

const props = withDefaults(defineProps<{
    loading?: boolean
    disabled?: boolean
}>(), {
    loading: false,
    disabled: false,
})

const emit = defineEmits<{
    create: []
}>()

const buttonText = computed(() => {
    return props.loading ? 'Saving...' : 'Save as Draft'
})

</script>
<template>
    <Button type="button" variant="default" :disabled="loading || disabled"
        class="flex items-center gap-2 bg-[rgb(var(--color-primary))] text-white hover:bg-[rgb(var(--color-primary)/0.8)]"
        @click="emit('create')">

        <Loader2 v-if="loading" class="size-5 animate-spin" />
        <Save v-else />

        <span>
            {{ buttonText }}
        </span>
    </Button>
</template>