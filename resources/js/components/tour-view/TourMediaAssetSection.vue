<script setup lang="ts">
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import AppImage from '@/components/AppImage.vue'

import {
    Pencil,
    Image as ImageIcon,
    Video,
    Play,
    Camera,
} from '@lucide/vue'

import { Button } from '@/components/ui/button'

import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from '@/components/ui/card'


const props = defineProps<{ tourId: number }>()
// --------------------------------------------------
// DUMMY MEDIA ASSETS
// --------------------------------------------------

const mediaAssets = ref([
    {
        id: 1,
        name: 'Boracay White Beach',
        url: 'https://images.unsplash.com/photo-1510414842594-a61c69b5ae57?w=900',
        featured: true,
    },
    {
        id: 2,
        name: 'Island View',
        url: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=900',
        featured: false,
    },
    {
        id: 3,
        name: 'Beach Resort',
        url: 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=900',
        featured: false,
    },
    {
        id: 4,
        name: 'Island Activities',
        url: 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=900',
        featured: false,
    },
])

const videoTour = ref({
    title: 'Discover the Beauty of Boracay',
    thumbnail: 'https://images.unsplash.com/photo-1533105079780-92b9be482077?w=1200',
    url: 'https://www.youtube.com/watch?v=ScMzIvxBSi4',
    duration: '02:45',
})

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
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 text-sm font-semibold">
                    <Camera class="size-4" />
                    Image Gallery
                </div>
                <span class="text-xs text-muted-foreground">
                    {{ mediaAssets.length }} images
                </span>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                <div v-for="asset in mediaAssets" :key="asset.id" class="overflow-hidden rounded-xl border bg-muted">
                    <div class="aspect-[4/3]">
                        <AppImage :src="asset.url" :alt="asset.name" class="size-full object-cover" />
                    </div>
                    <div class="p-2.5">
                        <p class="truncate text-xs font-medium">
                            {{ asset.name }}
                        </p>
                        <span v-if="asset.featured" class="mt-1 inline-block text-[10px] font-semibold text-amber-600">
                            FEATURED
                        </span>
                    </div>
                </div>
            </div>

            <div class="border-t pt-5">
                <div class="mb-3 flex items-center gap-2 text-sm font-semibold">
                    <Video class="size-4" />
                    Video Tour
                </div>

                <div class="grid gap-4 sm:grid-cols-[220px_1fr]">
                    <a :href="videoTour.url" target="_blank" rel="noopener noreferrer"
                        class="group relative aspect-video overflow-hidden rounded-xl bg-muted">
                        <AppImage :src="videoTour.thumbnail" :alt="videoTour.title" class="size-full object-cover" />
                        <div class="absolute inset-0 flex items-center justify-center bg-black/30">
                            <span class="flex size-12 items-center justify-center rounded-full bg-white/90 text-black">
                                <Play class="ml-0.5 size-5 fill-current" />
                            </span>
                        </div>
                        <span class="absolute bottom-2 right-2 rounded bg-black/70 px-2 py-1 text-[10px] text-white">
                            {{ videoTour.duration }}
                        </span>
                    </a>

                    <div class="flex flex-col justify-center gap-2">
                        <p class="text-sm font-semibold">
                            {{ videoTour.title }}
                        </p>
                        <p class="text-xs text-muted-foreground">
                            Promotional video for this tour package.
                        </p>
                        <a :href="videoTour.url" target="_blank" rel="noopener noreferrer"
                            class="text-xs font-medium text-primary underline underline-offset-4">
                            Open video
                        </a>
                    </div>
                </div>
            </div>
        </CardContent>
    </Card>
</template>