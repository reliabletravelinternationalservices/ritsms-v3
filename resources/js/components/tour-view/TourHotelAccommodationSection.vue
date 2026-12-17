<script setup lang="ts">
import AppImage from '@/components/AppImage.vue'
import { router } from '@inertiajs/vue3'


import {
    Pencil,
    Hotel,
} from '@lucide/vue'

import { Button } from '@/components/ui/button'

import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from '@/components/ui/card'
import type { Hotel as HotelProp } from '@/types/hotel'
import { formatFileSize } from '@/lib/utils'


defineProps<{ tourId: number, hotel: HotelProp | null }>()

// --------------------------------------------------
// DUMMY HOTELS
// --------------------------------------------------

</script>

<template>

    <Card class="overflow-hidden border-border/70 shadow-sm">
        <CardHeader class="flex flex-row items-center justify-between border-b">
            <CardTitle class="flex items-center gap-3 text-base">
                <span
                    class="flex size-10 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400">
                    <Hotel class="size-5" />
                </span>
                <div>
                    <p>Hotels & Accommodations</p>
                    <p class="text-xs font-normal text-muted-foreground">
                        Hotel descriptions and optional photos.
                    </p>
                </div>
            </CardTitle>

            <Button variant="outline" size="sm" class="gap-2"
                @click="router.visit(route('admin.tours.hotels.edit.index', { tour: tourId }))">
                <Pencil class="size-4" />
                Edit Hotels
            </Button>
        </CardHeader>

        <CardContent class="space-y-5 p-4 md:p-6">
            <div class="px-3.5 py-3">
                <div v-if="hotel?.body" class="
                    break-words text-sm leading-[1.45rem] text-foreground

                    [&_p]:my-1
                    [&_p:first-child]:mt-0
                    [&_p:last-child]:mb-0

                    [&_strong]:font-semibold
                    [&_strong]:text-foreground
                    [&_em]:italic

                    [&_ul]:my-1.5
                    [&_ul]:list-disc
                    [&_ul]:pl-5

                    [&_ol]:my-1.5
                    [&_ol]:list-decimal
                    [&_ol]:pl-5

                    [&_li]:my-0
                    [&_li]:pl-0.5
                    [&_li>p]:my-0

                    [&_ul_ul]:my-0
                    [&_ol_ol]:my-0

                    [&_a]:text-primary
                    [&_a]:underline

                    [&_blockquote]:my-1.5
                    [&_blockquote]:border-l-2
                    [&_blockquote]:border-amber-500/50
                    [&_blockquote]:pl-3
                    [&_blockquote]:italic
                " v-html="hotel.body" />

                <p v-else class="py-1 text-xs italic text-muted-foreground">
                    No hotel included.
                </p>
            </div>


            <div class="space-y-4 border-t pt-5">
                <!-- Header -->
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="space-y-1">
                        <h3 class="text-sm font-semibold">Hotel Gallery</h3>
                        <p class="text-sm text-muted-foreground">
                            Preview of the hotels and accommodations included in this tour.
                        </p>
                    </div>

                    <span class="inline-flex items-center rounded-full border bg-muted px-3 py-1 text-xs font-medium">
                        {{ hotel?.gallery?.length ?? 0 }} Images
                    </span>
                </div>

                <!-- Gallery -->
                <div v-if="hotel?.gallery?.length" class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                    <div v-for="image in hotel.gallery" :key="image.id"
                        class="group overflow-hidden rounded-xl border bg-card">
                        <!-- Image -->
                        <div class="relative aspect-[4/3] overflow-hidden bg-muted">
                            <AppImage :src="image.url" :alt="image.name"
                                class="size-full object-cover transition-transform duration-300 group-hover:scale-105" />

                            <div
                                class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-3 pt-8">
                                <p class="truncate text-xs font-medium text-white">
                                    {{ image.name }}
                                </p>
                            </div>
                        </div>

                        <!-- File details -->
                        <div class="flex items-center justify-between gap-2 px-3 py-2.5">
                            <span class="truncate text-xs text-muted-foreground">
                                {{ image.name }}
                            </span>

                            <span class="shrink-0 text-[11px] text-muted-foreground">
                                {{ formatFileSize(image.size) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Empty state -->
                <div v-else
                    class="flex flex-col items-center justify-center rounded-xl border border-dashed bg-muted/20 px-4 py-10 text-center">
                    <div class="mb-3 flex size-11 items-center justify-center rounded-full bg-muted">
                        <ImageIcon class="size-5 text-muted-foreground" />
                    </div>

                    <p class="text-sm font-medium">No hotel images yet</p>
                    <p class="mt-1 max-w-xs text-xs text-muted-foreground">
                        Hotel gallery images will appear here once they have been uploaded.
                    </p>
                </div>
            </div>

        </CardContent>
    </Card>
</template>
