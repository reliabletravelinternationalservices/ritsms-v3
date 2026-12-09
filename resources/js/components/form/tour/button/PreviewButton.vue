<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue'
import { Loader2, Eye } from '@lucide/vue'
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
        <Loader2 v-if="loading" class="size-4 animate-spin" />
        <Eye v-else class="size-4" />

        <span>{{ buttonText }}</span>
    </Button>
</template>
