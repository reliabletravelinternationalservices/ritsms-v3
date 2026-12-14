<script setup lang="ts">
import { BookOpen, CalendarClock, CalendarDays, Check, Clock, History, Info, Pencil, Plus, StickyNote, X } from '@lucide/vue';
import { Card, CardContent, CardHeader, CardTitle } from '../ui/card';
import { Button } from '../ui/button';
import { formatDateTime } from '@/lib/utils';
import { TourViewData } from '@/types/tour';
import { computed } from 'vue';


const props = defineProps<{
    tour: TourViewData
}>()

// --------------------------------------------------
// TOUR INFORMATION
// --------------------------------------------------

const contentSections = computed(() => [
    {
        title: 'Highlights',
        description: 'Key experiences and attractions.',
        icon: Plus,
        content: props.tour.highlights,
        color: 'text-amber-700 bg-amber-100 dark:text-amber-400 dark:bg-amber-950/50',
        accent: 'border-l-amber-400',
    },
    {
        title: 'Inclusions',
        description: 'What is included in this package.',
        icon: Check,
        content: props.tour.inclusions,
        color: 'text-emerald-700 bg-emerald-100 dark:text-emerald-400 dark:bg-emerald-950/50',
        accent: 'border-l-emerald-500',
    },
    {
        title: 'Exclusions',
        description: 'What is not included in this package.',
        icon: X,
        content: props.tour.exclusions,
        color: 'text-rose-700 bg-rose-100 dark:text-rose-400 dark:bg-rose-950/50',
        accent: 'border-l-rose-400',
    },
    {
        title: 'Terms & Conditions',
        description: 'Important booking policies and conditions.',
        icon: BookOpen,
        content: props.tour.terms_and_conditions,
        color: 'text-slate-700 bg-slate-100 dark:text-slate-300 dark:bg-slate-800',
        accent: 'border-l-slate-400',
    },
])


</script>

<template>
    <div class="space-y-5">

        <!-- BOOKING DEADLINE + ADMIN NOTES -->

        <div class="grid gap-4 lg:grid-cols-2">

            <Card class="overflow-hidden border-amber-200/70 shadow-sm dark:border-amber-900/40">
                <CardHeader
                    class="flex flex-row items-center justify-between space-y-0 bg-amber-50/60 pb-4 dark:bg-amber-950/20">
                    <CardTitle class="flex items-center gap-3 text-base">
                        <span
                            class="flex size-10 items-center justify-center rounded-lg bg-amber-100 text-amber-700 dark:bg-amber-900/50 dark:text-amber-400">
                            <CalendarClock class="size-5" />
                        </span>
                        <div>
                            <p>Booking Deadline</p>
                            <p class="mt-0.5 text-xs font-normal text-muted-foreground">
                                Tour selling availability
                            </p>
                        </div>
                    </CardTitle>

                    <Button variant="ghost" size="icon" title="Edit booking deadline">
                        <Pencil class="size-4" />
                    </Button>
                </CardHeader>

                <CardContent class="pt-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                        Selling Until
                    </p>

                    <p class="mt-2 text-2xl font-bold tracking-tight">
                        {{ formatDateTime(tour.booking_deadline) }}
                    </p>

                    <div class="mt-3 flex items-center gap-2 text-xs text-amber-700 dark:text-amber-400">
                        <Clock class="size-3.5" />
                        Controls the tour's selling deadline.
                    </div>
                </CardContent>
            </Card>

            <Card class="overflow-hidden border-slate-200 shadow-sm dark:border-slate-800">
                <CardHeader
                    class="flex flex-row items-center justify-between space-y-0 bg-slate-50/80 pb-4 dark:bg-slate-900/50">
                    <CardTitle class="flex items-center gap-3 text-base">
                        <span
                            class="flex size-10 items-center justify-center rounded-lg bg-slate-200/70 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                            <StickyNote class="size-5" />
                        </span>
                        <div>
                            <p>Admin Notes</p>
                            <p class="mt-0.5 text-xs font-normal text-muted-foreground">
                                Internal information only
                            </p>
                        </div>
                    </CardTitle>

                    <Button variant="ghost" size="icon" title="Edit admin notes">
                        <Pencil class="size-4" />
                    </Button>
                </CardHeader>

                <CardContent class="pt-5">
                    <p class="whitespace-pre-line text-sm leading-relaxed text-muted-foreground">
                        {{ tour.notes || 'No internal notes have been added.' }}
                    </p>
                </CardContent>
            </Card>

        </div>

        <!-- TOUR INFORMATION CONTENT -->

        <Card class="border-border/70 shadow-sm">
            <CardHeader>
                <CardTitle class="flex items-center gap-3 text-base">
                    <span
                        class="flex size-9 items-center justify-center rounded-lg bg-amber-100 text-amber-700 dark:bg-amber-950/50 dark:text-amber-400">
                        <Info class="size-5" />
                    </span>
                    Tour Information
                </CardTitle>
                <p class="text-sm text-muted-foreground">
                    General configuration and package policies.
                </p>
            </CardHeader>

            <CardContent>
                <div class="grid gap-4 lg:grid-cols-2">
                    <Card v-for="section in contentSections" :key="section.title"
                        class="border-border/70 border-l-[3px] shadow-sm" :class="section.accent">
                        <CardHeader class="pb-3">
                            <CardTitle class="flex items-center gap-3 text-base">
                                <span class="flex size-9 items-center justify-center rounded-lg" :class="section.color">
                                    <component :is="section.icon" class="size-4" />
                                </span>

                                <div>
                                    <p>{{ section.title }}</p>
                                    <p class="mt-0.5 text-xs font-normal text-muted-foreground">
                                        {{ section.description }}
                                    </p>
                                </div>
                            </CardTitle>
                        </CardHeader>

                        <CardContent>
                            <div v-if="section.content" class="prose prose-sm max-w-none break-words dark:prose-invert"
                                v-html="section.content" />

                            <div v-else class="rounded-lg bg-muted/40 p-3 text-sm italic text-muted-foreground">
                                No content provided.
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </CardContent>
        </Card>

        <!-- RECORD INFORMATION -->

        <Card class="border-border/70 shadow-sm">
            <CardHeader>
                <CardTitle class="flex items-center gap-3 text-base">
                    <span
                        class="flex size-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                        <History class="size-5" />
                    </span>
                    Record Information
                </CardTitle>
            </CardHeader>

            <CardContent>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="rounded-lg bg-muted/50 p-4">
                        <div class="flex items-center gap-2 text-muted-foreground">
                            <CalendarDays class="size-4" />
                            <p class="text-xs font-medium">Created At</p>
                        </div>
                        <p class="mt-2 text-sm font-semibold">
                            {{ formatDateTime(tour.created_at) }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-muted/50 p-4">
                        <div class="flex items-center gap-2 text-muted-foreground">
                            <Clock class="size-4" />
                            <p class="text-xs font-medium">Last Updated</p>
                        </div>
                        <p class="mt-2 text-sm font-semibold">
                            {{ formatDateTime(tour.updated_at) }}
                        </p>
                    </div>
                </div>
            </CardContent>
        </Card>
    </div>

</template>