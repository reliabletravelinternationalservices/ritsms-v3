<script setup lang="ts">
import AppImage from '@/components/AppImage.vue'
import type { TourTableThumbnail } from '@/types/tour'

defineProps<{
    code: string
    name: string
    thumbnail?: TourTableThumbnail | null
}>()

const emit = defineEmits<{
    click: []
}>()
</script>


<template>
    <div class="flex w-full min-w-0 max-w-62 items-center gap-2">
        <!-- Thumbnail -->
        <div class="h-10 w-14 shrink-0 overflow-hidden rounded-sm border border-border bg-muted">
            <AppImage :src="thumbnail?.url" :alt="thumbnail?.alt_text || thumbnail?.file_name"
                class="h-full w-full rounded-sm" />
        </div>

        <!-- Tour Details -->
        <button type="button" class="flex min-w-0 flex-1 flex-col items-start overflow-hidden text-left"
            @click="emit('click')">
            <span class="block w-full truncate text-xs font-medium text-yellow-600 hover:underline">
                {{ code }}
            </span>

            <span class="block w-full truncate text-sm text-foreground hover:text-primary" :title="name">
                {{ name }}
            </span>
        </button>
    </div>
</template>
