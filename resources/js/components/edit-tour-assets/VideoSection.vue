<script setup lang="ts">
import { Video, Upload, Trash2, Film } from '@lucide/vue'

import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'

import type { ImageData } from '@/types/media'

const video = defineModel<ImageData | undefined>({
    required: true,
})

const emit = defineEmits<{
    add: [file: File]
    remove: []
    update: [name: string]
}>()

function handleUpload(event: Event) {
    const input = event.target as HTMLInputElement
    const file = input.files?.[0]

    if (file) emit('add', file)

    input.value = ''
}
</script>

<template>
    <Card class="overflow-hidden">
        <!-- HEADER -->
        <CardHeader class="flex flex-row items-center justify-between border-b px-4 py-3">
            <CardTitle class="flex items-center gap-2 text-sm">
                <Video class="size-4 text-muted-foreground" />
                Promotional Video
            </CardTitle>

            <span class="text-xs text-muted-foreground">
                {{ video ? '1 / 1' : '0 / 1' }}
            </span>
        </CardHeader>

        <CardContent class="space-y-4 p-4">
            <!-- VIDEO PREVIEW -->
            <div v-if="video" class="overflow-hidden rounded-lg border">
                <div class="relative aspect-video bg-black">
                    <video :key="video.url" :src="video.url" controls playsinline class="size-full object-contain" />
                </div>

                <div class="space-y-3 p-3">
                    <Input :model-value="video.name" placeholder="Video name"
                        @update:model-value="emit('update', $event)" />

                    <div class="flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate text-xs text-muted-foreground">
                                {{ video.name }}
                            </p>
                            <p class="text-xs text-muted-foreground">
                                {{ (video.size / (1024 * 1024)).toFixed(2) }} MB
                            </p>
                        </div>

                        <Button type="button" variant="ghost" size="sm"
                            class="shrink-0 text-destructive hover:text-destructive" @click="emit('remove')">
                            <Trash2 class="mr-2 size-4" />
                            Remove
                        </Button>
                    </div>
                </div>
            </div>

            <!-- EMPTY / UPLOAD -->
            <label v-else
                class="flex aspect-video cursor-pointer flex-col items-center justify-center gap-3 rounded-lg border border-dashed bg-muted/20 px-4 text-center transition-colors hover:bg-muted/40">
                <span class="flex size-11 items-center justify-center rounded-xl bg-background shadow-sm">
                    <Upload class="size-5 text-muted-foreground" />
                </span>

                <div class="space-y-1">
                    <p class="text-sm font-medium">
                        Upload promotional video
                    </p>
                    <p class="text-xs text-muted-foreground">
                        Click to browse your files
                    </p>
                </div>

                <input type="file" accept="video/mp4,video/quicktime,video/webm" class="hidden"
                    @change="handleUpload" />
            </label>

            <!-- INFORMATION -->
            <div class="flex items-start gap-2 rounded-md bg-muted/30 p-3">
                <Film class="mt-0.5 size-4 shrink-0 text-muted-foreground" />

                <div class="space-y-1 text-xs text-muted-foreground">
                    <p>Only one promotional video per tour.</p>
                    <p>Maximum duration: 60 seconds.</p>
                    <p>Supported formats: MP4, MOV and WebM.</p>
                </div>
            </div>
        </CardContent>
    </Card>
</template>
