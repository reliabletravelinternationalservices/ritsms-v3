<script setup lang="ts">
import { computed, ref } from 'vue'
import { router } from '@inertiajs/vue3'

import {
    Eye,
    Pencil,
    CalendarDays,

    EyeOff,
    CalendarCheck,
} from '@lucide/vue'

import { Button } from '@/components/ui/button'

import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from '@/components/ui/card'

defineProps<{ tourId: number }>()

const formatDate = (date: string | null | undefined) => {
    if (!date) return 'Not specified'

    const parsedDate = new Date(date)

    if (Number.isNaN(parsedDate.getTime())) return 'Not specified'

    return new Intl.DateTimeFormat('en-PH', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    }).format(parsedDate)
}



// --------------------------------------------------
// DUMMY DEPARTURES
// --------------------------------------------------

interface Departure {
    id: number
    date: string
    availability: string
}

interface DepartureGroup {
    id: number
    year: number
    title: string
    visible: boolean
    departures: Departure[]
}

const departureGroups = ref<DepartureGroup[]>([
    {
        id: 1,
        year: 2026,
        title: '2026 Scheduled Departures',
        visible: true,
        departures: [
            { id: 1, date: '2026-01-15', availability: 'Available' },
            { id: 2, date: '2026-02-12', availability: 'Available' },
            { id: 3, date: '2026-03-19', availability: 'Few Slots' },
            { id: 4, date: '2026-04-16', availability: 'Available' },
            { id: 5, date: '2026-05-21', availability: 'Fully Booked' },
            { id: 6, date: '2026-06-18', availability: 'Available' },
            { id: 7, date: '2026-07-16', availability: 'Available' },
            { id: 8, date: '2026-08-20', availability: 'Few Slots' },
            { id: 9, date: '2026-09-17', availability: 'Available' },
            { id: 10, date: '2026-10-15', availability: 'Available' },
            { id: 11, date: '2026-11-19', availability: 'Available' },
            { id: 12, date: '2026-12-17', availability: 'Available' },
        ],
    },
    {
        id: 2,
        year: 2027,
        title: '2027 Scheduled Departures',
        visible: true,
        departures: [
            { id: 13, date: '2027-01-14', availability: 'Available' },
            { id: 14, date: '2027-02-18', availability: 'Available' },
            { id: 15, date: '2027-03-18', availability: 'Available' },
            { id: 16, date: '2027-04-15', availability: 'Available' },
        ],
    },
    {
        id: 3,
        year: 2028,
        title: '2028 Scheduled Departures',
        visible: false,
        departures: [
            { id: 17, date: '2028-01-20', availability: 'Available' },
            { id: 18, date: '2028-02-17', availability: 'Available' },
        ],
    },
])

const totalDepartureDates = computed(() =>
    departureGroups.value.reduce(
        (total, group) => total + group.departures.length,
        0
    )
)


</script>
<template>
    <Card class="overflow-hidden border-border/70 shadow-sm">
        <CardHeader class="flex flex-row items-center justify-between border-b">
            <CardTitle class="flex items-center gap-3 text-base">
                <span
                    class="flex size-10 items-center justify-center rounded-lg bg-amber-100 text-amber-700 dark:bg-amber-950/50 dark:text-amber-400">
                    <CalendarCheck class="size-5" />
                </span>
                <div>
                    <p>Scheduled Departures</p>
                    <p class="text-xs font-normal text-muted-foreground">
                        Departure dates organized by year.
                    </p>
                </div>
            </CardTitle>

            <Button variant="outline" size="sm" class="gap-2"
                @click="router.visit(route('admin.tours.schedules.edit.index', { tour: tourId }))">
                <Pencil class="size-4" />
                Edit Schedules
            </Button>
        </CardHeader>

        <CardContent class="space-y-5 p-4 md:p-6">

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                <div class="rounded-lg bg-muted/50 p-4">
                    <p class="text-xs text-muted-foreground">Departure Groups</p>
                    <p class="mt-1 text-xl font-bold">
                        {{ departureGroups.length }}
                    </p>
                </div>

                <div class="rounded-lg bg-muted/50 p-4">
                    <p class="text-xs text-muted-foreground">Total Dates</p>
                    <p class="mt-1 text-xl font-bold">
                        {{ totalDepartureDates }}
                    </p>
                </div>

                <div class="col-span-2 rounded-lg bg-muted/50 p-4 sm:col-span-1">
                    <p class="text-xs text-muted-foreground">Visible Groups</p>
                    <p class="mt-1 text-xl font-bold">
                        {{departureGroups.filter(group => group.visible).length}}
                    </p>
                </div>
            </div>

            <div v-for="group in departureGroups" :key="group.id" class="overflow-hidden rounded-xl border">
                <div class="flex flex-wrap items-center justify-between gap-3 bg-muted/40 p-4">
                    <div class="flex items-center gap-3">
                        <div class="flex size-10 items-center justify-center rounded-lg bg-background">
                            <CalendarDays class="size-5 text-amber-600" />
                        </div>

                        <div>
                            <h3 class="text-sm font-semibold">{{ group.title }}</h3>
                            <p class="text-xs text-muted-foreground">
                                {{ group.departures.length }} departure dates
                            </p>
                        </div>
                    </div>

                    <span class="flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-medium" :class="group.visible
                        ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300'
                        : 'bg-muted text-muted-foreground'">
                        <Eye v-if="group.visible" class="size-3" />
                        <EyeOff v-else class="size-3" />
                        {{ group.visible ? 'Visible' : 'Hidden' }}
                    </span>
                </div>

                <!-- Admin can always see all dates, even hidden groups -->

                <div class="grid grid-cols-2 gap-2 p-4 sm:grid-cols-3 lg:grid-cols-4">
                    <div v-for="departure in group.departures" :key="departure.id"
                        class="rounded-lg border bg-card p-3">
                        <p class="text-xs text-muted-foreground">Departure Date</p>
                        <p class="mt-1 text-sm font-semibold">
                            {{ formatDate(departure.date) }}
                        </p>

                        <span class="mt-2 inline-block rounded-full px-2 py-1 text-[10px] font-semibold" :class="{
                            'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300': departure.availability === 'Available',
                            'bg-amber-100 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300': departure.availability === 'Few Slots',
                            'bg-rose-100 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300': departure.availability === 'Fully Booked',
                        }">
                            {{ departure.availability }}
                        </span>
                    </div>
                </div>

                <div v-if="!group.visible" class="border-t bg-muted/20 px-4 py-2 text-xs text-muted-foreground">
                    This group is hidden from the public tour page.
                </div>
            </div>

        </CardContent>
    </Card>
</template>