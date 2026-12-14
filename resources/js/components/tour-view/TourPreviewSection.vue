<script setup lang="ts">

import AppImage from '@/components/AppImage.vue'


import {
    MapPin,
    Timer,
    Hash,
    Plane,
} from '@lucide/vue'


import {
    Card,
    CardContent,
} from '@/components/ui/card'
import { capitalize } from '@/lib/utils';
import { TourViewData } from '@/types/tour';

defineProps<{ tour: TourViewData }>()



</script>

<template>
    <Card class="overflow-hidden border-border/70 shadow-sm">
        <CardContent
            class="bg-gradient-to-br from-amber-50/70 via-background to-background p-4 dark:from-amber-950/15 md:p-6">
            <div class="grid gap-5 md:grid-cols-[240px_1fr]">

                <!-- THUMBNAIL -->

                <div
                    class="group relative aspect-[16/10] overflow-hidden rounded-xl bg-muted shadow-sm ring-1 ring-amber-500/20">
                    <AppImage :src="tour.thumbnail?.url" :alt="tour.thumbnail?.alt_text || tour.thumbnail?.file_name"
                        class="size-full object-cover transition-transform duration-500 group-hover:scale-105" />

                    <div
                        class="absolute bottom-3 left-3 rounded-md bg-black/65 px-3 py-1.5 text-xs font-medium text-white">
                        {{ tour.code }}
                    </div>
                </div>

                <!-- TOUR DETAILS -->

                <div class="flex min-w-0 flex-col justify-between gap-4">
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs font-bold tracking-wider text-amber-700 dark:text-amber-400">
                                TOUR CODE: {{ tour.code }}
                            </p>

                            <h2 class="mt-1 break-words text-2xl font-bold tracking-tight md:text-3xl">
                                {{ tour.name }}
                            </h2>
                        </div>

                        <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
                            {{ tour.description || 'No tour description provided.' }}
                        </p>
                    </div>

                    <!-- QUICK DETAILS -->

                    <div
                        class="flex flex-wrap items-center gap-x-6 gap-y-3 border-t border-amber-200/60 pt-4 dark:border-amber-900/40">

                        <div class="flex items-center gap-2.5">
                            <Timer class="size-4 text-amber-600" />
                            <div>
                                <p class="text-xs text-muted-foreground">Duration</p>
                                <p class="text-sm font-semibold">{{ tour.duration ?? 'N/A' }} Days</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <MapPin class="size-4 text-amber-600" />
                            <div>
                                <p class="text-xs text-muted-foreground">Category</p>
                                <p class="text-sm font-semibold">{{ capitalize(tour.category) }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <Hash class="size-4 text-amber-600" />
                            <div>
                                <p class="text-xs text-muted-foreground">Tour Type</p>
                                <p class="text-sm font-semibold">{{ capitalize(tour.tour_type) }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <Plane class="size-4 text-amber-600" />
                            <div>
                                <p class="text-xs text-muted-foreground">Itinerary Type</p>
                                <p class="text-sm font-semibold">{{ capitalize(tour.itinerary_type) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </CardContent>
    </Card>
</template>