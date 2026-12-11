<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue'
import { Eye } from '@lucide/vue'

withDefaults(defineProps<{
    disabled?: boolean
}>(), {
    disabled: false,
})

const emit = defineEmits<{
    preview: []
}>()

</script>

<template>
    <Button type="button" variant="outline" :disabled="disabled" class="flex items-center gap-2"
        @click="emit('preview')">
        <Eye class="size-4" />
        <span>Preview</span>
    </Button>
</template>
