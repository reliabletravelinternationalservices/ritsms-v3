<script setup lang="ts">
import {
    Plus,
    Images,
} from '@lucide/vue'

import { ImageData } from '@/types/media'
import FilePickerButton from '../button/FilePickerButton.vue'
import EmptyImagePlaceholder from './placeholder/EmptyImagePlaceholder.vue'
import ImageAssetCard from '../card/ImageAssetCard.vue'
import { VueDraggable } from 'vue-draggable-plus'


const images = defineModel<ImageData[]>({
    required: true
})


const emit = defineEmits<{
    add: [files: File[]]
    remove: [key: string]
    sort: []
}>()

</script>

<template>
    <section class="space-y-4">

        <!-- Section Header -->
        <div class="flex flex-wrap items-center justify-between gap-3">

            <div class="flex items-start gap-3">
                <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                    <Images class="size-5" />
                </div>

                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-base font-semibold">
                            Hotel Gallery
                        </h2>

                        <span v-if="images?.length > 0"
                            class="rounded-full bg-muted px-2 py-0.5 text-xs font-medium text-zinc-500">
                            {{ images?.length ?? 0 }} total
                        </span>
                    </div>

                    <p class="text-xs leading-relaxed text-muted-foreground">
                        Manage photos of hotels mentioned in your description.
                    </p>
                </div>
            </div>

            <FilePickerButton type="button" size="sm" variant="outline" :accept="'image/*'" multiple
                @change="emit('add', $event)">
                <Plus class="size-4" />
                Add Images
            </FilePickerButton>
        </div>

        <!-- Gallery Empty State -->
        <EmptyImagePlaceholder v-if="!images.length" @change="emit('add', $event)" />

        <!-- Image Gallery -->
        <VueDraggable v-else v-model="images" :animation="200" handle=".drag-handle" ghost-class="opacity-40"
            chosen-class="cursor-grabbing" class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4"
            @end="emit('sort')">
            <ImageAssetCard v-for="image in images" :key="image.key" :image="image" @remove="emit('remove', $event)"
                @rename="(value) => { image.name = value.toString() }" />
        </VueDraggable>

        <!-- Gallery Footer -->
        <p v-if="images.length" class="text-xs text-muted-foreground">
            Use the drag icon to arrange the display
            order. Image names can be edited independently.
        </p>

    </section>
</template>