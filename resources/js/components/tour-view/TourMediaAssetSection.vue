<script setup lang="ts">
import { router } from '@inertiajs/vue3'
import AppImage from '@/components/AppImage.vue'

import {
    Pencil,
    Image as ImageIcon,
    Video,
    Camera,
    Images,
    Film,
} from '@lucide/vue'

import { Button } from '@/components/ui/button'

import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from '@/components/ui/card'

import { MediaAsset } from '@/types/media'
import { formatFileSize } from '@/lib/utils'


defineProps<{
    tourId: number
    gallery: MediaAsset[] | null
    video: MediaAsset | null
}>()


</script>

<template>
    <Card class="overflow-hidden border-border/70 shadow-sm">
        <CardHeader class="flex flex-row items-center justify-between border-b">
            <CardTitle class="flex items-center gap-3 text-base">
                <span
                    class="flex size-10 items-center justify-center rounded-lg bg-violet-100 text-violet-700 dark:bg-violet-950/50 dark:text-violet-400">
                    <ImageIcon class="size-5" />
                </span>

                <div>
                    <p>Media Assets</p>
                    <p class="text-xs font-normal text-muted-foreground">
                        Tour images and promotional video.
                    </p>
                </div>
            </CardTitle>

            <Button variant="outline" size="sm" class="gap-2"
                @click="router.visit(route('admin.tours.assets.edit.index', { tour: tourId }))">
                <Pencil class="size-4" />
                Edit Assets
            </Button>
        </CardHeader>

        <CardContent class="space-y-5 p-4 md:p-6">
            <!-- IMAGE GALLERY -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 text-sm font-semibold">
                    <Camera class="size-4" />
                    Image Gallery
                </div>

                <span class="text-xs text-muted-foreground">
                    {{ gallery?.length ?? 0 }} images
                </span>
            </div>

            <div v-if="gallery?.length" class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                <div v-for="asset in gallery" :key="asset.id" class="overflow-hidden rounded-xl border bg-muted">
                    <div class="aspect-[4/3]">
                        <AppImage :src="asset.url" :alt="asset.name" class="size-full object-cover" />
                    </div>

                    <div class="p-2.5">
                        <p class="truncate text-xs font-medium">
                            {{ asset.name }}
                        </p>

                        <span class="mt-1 inline-block text-[10px] font-semibold text-muted-foreground">
                            {{ formatFileSize(asset.size) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- EMPTY GALLERY -->
            <div v-else
                class="flex flex-col items-center justify-center rounded-xl border border-dashed bg-muted/30 px-4 py-10 text-center">
                <span class="mb-3 flex size-12 items-center justify-center rounded-full bg-muted">
                    <Images class="size-6 text-muted-foreground" />
                </span>

                <p class="text-sm font-medium">No gallery images</p>
                <p class="mt-1 text-xs text-muted-foreground">
                    Add images to showcase this tour package.
                </p>
            </div>

            <!-- VIDEO -->
            <div class="border-t pt-5">
                <div class="mb-3 flex items-center gap-2 text-sm font-semibold">
                    <Video class="size-4" />
                    Video Tour
                </div>

                <div v-if="video" class="grid gap-4 sm:grid-cols-[220px_1fr]">
                    <div ref="videoContainer" class="group relative aspect-video overflow-hidden rounded-xl bg-black">
                        <video ref="videoPlayer" :src="video.url" class="size-full object-contain" controls
                            preload="metadata" playsinline />
                    </div>

                    <div class="flex flex-col justify-center gap-2">
                        <p class="text-sm font-semibold">
                            {{ video.name }}
                        </p>

                        <p class="text-xs text-muted-foreground">
                            Promotional video for this tour package.
                        </p>

                        <span class="text-xs text-muted-foreground">
                            {{ formatFileSize(video.size) }}
                        </span>
                    </div>
                </div>

                <!-- EMPTY VIDEO -->
                <div v-else
                    class="flex flex-col items-center justify-center rounded-xl border border-dashed bg-muted/30 px-4 py-10 text-center">
                    <span class="mb-3 flex size-12 items-center justify-center rounded-full bg-muted">
                        <Film class="size-6 text-muted-foreground" />
                    </span>

                    <p class="text-sm font-medium">No promotional video</p>
                    <p class="mt-1 text-xs text-muted-foreground">
                        Upload a video to give visitors a preview of this tour.
                    </p>
                </div>
            </div>
        </CardContent>
    </Card>
</template>
