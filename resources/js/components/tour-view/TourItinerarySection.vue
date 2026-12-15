<script setup lang="ts">
import type { TourViewItinerary } from '@/types/tour'

import {
    Pencil,
    Map,
    CalendarDays,
    Plane,
    Compass,
} from '@lucide/vue'

import { Button } from '@/components/ui/button'
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from '@/components/ui/card'

import { router } from '@inertiajs/vue3'

interface Props {
    tourId: number
    itinerary: TourViewItinerary[] | null
}

const props = defineProps<Props>()
</script>

<template>
    <Card class="overflow-hidden border-border/70 shadow-sm">
        <!-- Header -->
        <CardHeader class="flex flex-row items-center justify-between gap-3 border-b px-5 py-4">
            <CardTitle class="flex items-center gap-3 text-base">
                <span
                    class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400">
                    <Map class="size-5" />
                </span>

                <div>
                    <p class="font-semibold">Tour Itinerary</p>
                    <p class="text-xs font-normal text-muted-foreground">
                        A quick look at the journey
                    </p>
                </div>
            </CardTitle>

            <Button variant="outline" size="sm" class="shrink-0 gap-2"
                @click="router.get(route('admin.tours.itinerary.edit.index', { tour: tourId }))">
                <Pencil class="size-3.5" />
                <span class="hidden sm:inline">Edit Itinerary</span>
                <span class="sm:hidden">Edit</span>
            </Button>
        </CardHeader>

        <CardContent class="p-5">
            <template v-if="props.itinerary?.length">
                <!-- Overview -->
                <div class="mb-5 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2 text-sm text-muted-foreground">
                        <CalendarDays class="size-4 text-amber-500" />
                        <span>
                            <strong class="font-semibold text-foreground">
                                {{ props.itinerary.length }}
                            </strong>
                            {{ props.itinerary.length === 1 ? 'day' : 'days' }} itinerary
                        </span>
                    </div>

                    <div class="flex items-center gap-1.5 text-xs text-muted-foreground">
                        <Plane class="size-3.5 text-blue-500" />
                        Travel plan
                    </div>
                </div>

                <!-- Compact Day Grid -->
                <div class="grid grid-cols-1 gap-3 lg:grid-cols-2">
                    <section v-for="item in props.itinerary" :key="item.id"
                        class="min-w-0 overflow-hidden rounded-lg border border-border/70 bg-card transition-colors hover:border-amber-500/30">
                        <!-- Day Header -->
                        <div class="flex items-center gap-3 border-b border-border/60 bg-muted/20 px-3.5 py-2.5">
                            <div
                                class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-amber-500/10 text-sm font-bold tabular-nums text-amber-600 dark:text-amber-400">
                                {{ String(item.day_no).padStart(2, '0') }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <h3 class="truncate text-sm font-semibold text-foreground">
                                    {{ item.title || `Day ${item.day_no}` }}
                                </h3>

                                <p class="text-[10px] font-medium uppercase tracking-wider text-muted-foreground">
                                    Day {{ item.day_no }} activities
                                </p>
                            </div>

                            <Compass class="size-4 shrink-0 text-muted-foreground/50" />
                        </div>

                        <!-- Activities -->
                        <div class="px-3.5 py-3">
                            <div v-if="item.activities" class="
                                    break-words text-sm leading-[1.45rem] text-muted-foreground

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
                                " v-html="item.activities" />

                            <p v-else class="py-1 text-xs italic text-muted-foreground">
                                No activities scheduled.
                            </p>
                        </div>
                    </section>
                </div>
            </template>

            <!-- Empty State -->
            <div v-else
                class="flex flex-col items-center justify-center rounded-xl border border-dashed border-border bg-muted/10 px-4 py-10 text-center">
                <span
                    class="mb-3 flex size-12 items-center justify-center rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400">
                    <Map class="size-5" />
                </span>

                <p class="text-sm font-semibold">
                    No itinerary yet
                </p>

                <p class="mt-1 max-w-xs text-xs text-muted-foreground">
                    Add daily activities to organize the tour schedule.
                </p>

                <Button variant="outline" size="sm" class="mt-4 gap-2"
                    @click="router.get(route('admin.tours.itinerary.edit.index', { tour: tourId }))">
                    <Pencil class="size-3.5" />
                    Create Itinerary
                </Button>
            </div>
        </CardContent>
    </Card>
</template>
