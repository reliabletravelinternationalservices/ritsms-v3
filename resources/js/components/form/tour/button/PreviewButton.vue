<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue'
import { Eye } from '@lucide/vue'
import { computed } from 'vue'

const props = withDefaults(defineProps<{
    loading?: boolean
    disabled?: boolean
}>(), {
    loading: false,
    disabled: false,
})

const emit = defineEmits<{
    preview: []
}>()

const buttonText = computed(() => {
    return props.loading ? 'Loading Preview...' : 'Preview'
})
</script>

<template>
    <Button type="button" variant="outline" :disabled="loading || disabled" class="flex items-center gap-2"
        @click="emit('preview')">
        <Eye class="size-4" />
        <span>{{ buttonText }}</span>
    </Button>
</template>
