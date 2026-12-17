<script setup lang="ts">
import { ImagePlus } from '@lucide/vue'
import { computed } from 'vue'
import { VueDraggable } from 'vue-draggable-plus'

import { Card, CardContent, CardHeader, CardTitle } from '../ui/card'
import UploadImagesButton from './button/UploadImagesButton.vue'
import ImageCard from './card/ImageCard.vue'
import EmptyImagePlaceholder from './placeholder/EmptyImagePlaceholder.vue'
import CardFooter from './card/CardFooter.vue'

import type { ImageData } from '@/types/media'

const images = defineModel<ImageData[]>({
    required: true,
})

const MAX_IMAGES = 10

const remainingUpload = computed(() => MAX_IMAGES - images.value.length)

const emit = defineEmits<{
    remove: [key: string]
    add: [files: File[]]
    sort: []
}>()

</script>

<template>
    <Card class="overflow-hidden">
        <!-- HEADER -->
        <CardHeader class="flex flex-row items-center justify-between border-b px-4 py-3">
            <CardTitle class="flex items-center gap-2 text-sm">
                <ImagePlus class="size-4 text-muted-foreground" />
                Image Gallery
            </CardTitle>

            <span class="text-xs tabular-nums text-muted-foreground">
                {{ images.length }} / {{ MAX_IMAGES }}
            </span>
        </CardHeader>

        <CardContent class="space-y-4 p-4">
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                <VueDraggable v-model="images" item-key="key" :animation="200" ghost-class="opacity-40"
                    handle=".drag-handle" class="contents" @end="emit('sort')">
                    <div v-for="item in images" :key="item.key" class="min-w-0">
                        <ImageCard :image="item" @remove="emit('remove', $event)" @rename="(value) => {
                            item.name = value ?? ''
                        }" />
                    </div>
                </VueDraggable>

                <UploadImagesButton v-if="remainingUpload > 0" :remaining-upload="remainingUpload"
                    @upload="emit('add', $event)" />
            </div>

            <EmptyImagePlaceholder v-if="images.length === 0" />

            <CardFooter :max-upload="MAX_IMAGES" />
        </CardContent>
    </Card>
</template>