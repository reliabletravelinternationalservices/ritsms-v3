<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import { ref } from 'vue'

import AppLayout from '@/layouts/AppLayout.vue'
import type { BreadcrumbItem } from '@/types'

import { truncateText } from '@/lib/utils'

import {
    CalendarDays,
    CalendarRange,
    Plane,
    Settings2,
    ArrowRight,
    Clock,
    Users,
    PhilippinePeso,
    Plus,
    ChevronDown,
    CalendarCheck,
    LucideCalendarSync,
} from '@lucide/vue'

import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Checkbox } from '@/components/ui/checkbox'

import FormMain from '@/components/form/tour/FormMain.vue'
import FormHeader from '@/components/form/tour/FormHeader.vue'
import FormBody from '@/components/form/tour/FormBody.vue'
import FormNav from '@/components/form/tour/FormNav.vue'
import FormField from '@/components/form/tour/FormField.vue'
import Label from '@/components/form/Label.vue'
import ScrollToTopButton from '@/components/ScrollToTopButton.vue'
import MultiDatePicker from '@/components/MultiDatePicker.vue'

// --------------------------------------------------
// Props
// --------------------------------------------------

interface Props {
    tour: {
        id: number
        name: string
    }
}

const props = defineProps<Props>()

// --------------------------------------------------
// Breadcrumbs
// --------------------------------------------------

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Tour Management',
        href: '#',
    },
    {
        title: truncateText(props.tour.name),
        href: '#',
    },
    {
        title: 'Manage Schedules',
        href: '#',
    },
]

// --------------------------------------------------
// Dummy Data
// --------------------------------------------------

const loading = ref(false)

const isCustomized = ref(true)

const selectedDates = ref([
    '2027-01-15',
    '2027-01-22',
    '2027-02-05',
    '2027-02-19',
])

const bookingDeadline = ref('2027-01-05')

// Default Pricing
const defaultSchedule = ref({
    base_price: '28988',
    discounted_price: '26988',
    min_pax: '2',
    max_pax: '20',

    airline_name: 'Philippine Airlines',
    departure_flight_no: 'PR 300',
    return_flight_no: 'PR 301',

    departure_time: '08:30',
    return_time: '21:45',
})

// Customized Schedules
const schedules = ref([
    {
        departure_date: '2027-01-15',
        base_price: '26988',
        discounted_price: '24988',
        min_pax: '2',
        max_pax: '20',

        airline_name: 'Philippine Airlines',
        departure_flight_no: 'PR 300',
        return_flight_no: 'PR 301',

        departure_time: '08:30',
        return_time: '21:45',
    },
    {
        departure_date: '2027-01-22',
        base_price: '28988',
        discounted_price: '26988',
        min_pax: '2',
        max_pax: '15',

        airline_name: 'Cebu Pacific',
        departure_flight_no: '5J 110',
        return_flight_no: '5J 111',

        departure_time: '10:15',
        return_time: '20:30',
    },
    {
        departure_date: '2027-02-05',
        base_price: '30988',
        discounted_price: '',
        min_pax: '4',
        max_pax: '25',

        airline_name: 'Philippine Airlines',
        departure_flight_no: 'PR 300',
        return_flight_no: 'PR 301',

        departure_time: '08:30',
        return_time: '21:45',
    },
    {
        departure_date: '2027-02-19',
        base_price: '32988',
        discounted_price: '29988',
        min_pax: '2',
        max_pax: '20',

        airline_name: 'Cebu Pacific',
        departure_flight_no: '5J 110',
        return_flight_no: '5J 111',

        departure_time: '10:15',
        return_time: '20:30',
    },
])

// --------------------------------------------------
// UI State
// --------------------------------------------------

const expandedSchedules = ref<string[]>([
    '2027-01-15',
])

// --------------------------------------------------
// Placeholder Functions
// --------------------------------------------------

function saveSchedules() {
    // Save schedules
}

function addDepartureDate() {
    // Add departure date
}

function removeDepartureDate() {
    // Remove departure date
}

function toggleCustomize() {
    // Toggle customized pricing and schedules
}

function toggleSchedule(date: string) {
    // Toggle schedule accordion
}

function formatDate(date: string) {
    // Format departure date
}

function formatEndDate(date: string) {
    // Calculate tour end date based on duration
}

</script>

<template>

    <Head title="Edit Schedules" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <FormMain>

            <!-- Header -->
            <FormHeader>
                <div class="ml-auto flex items-center gap-2">
                    <Button type="button" size="sm" :disabled="loading" @click="saveSchedules">
                        {{ loading ? 'Saving...' : 'Save Changes' }}
                    </Button>
                </div>
            </FormHeader>

            <FormBody>

                <FormNav class="flex items-center justify-between">
                    <div class="flex w-full flex-col px-3 py-3">
                        <div class="flex items-center gap-2">
                            <CalendarRange class="size-4 text-primary" />

                            <span class="text-lg font-semibold">
                                Tour Schedules
                            </span>
                        </div>

                        <p class="text-xs leading-relaxed text-muted-foreground">
                            Manage departure dates, booking deadlines, pricing,
                            and flight information.
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <MultiDatePicker placeholder="Select multiple dates" @change="() => { }"
                            trigger-class="h-10 w-full" />
                        <button type="button" class="text-sm text-red-600 italic underline">
                            <LucideCalendarSync class="size-5" />
                        </button>
                    </div>
                </FormNav>

                <FormField>
                    <div class="w-full space-y-6">

                        <!-- ================================= -->
                        <!-- DATES & PRICING -->
                        <!-- ================================= -->

                        <section class="space-y-4">

                            <div class="flex items-center gap-2 border-b-2 border-foreground py-2">
                                <CalendarDays class="size-4" />

                                <h2 class="text-sm font-bold uppercase">
                                    Dates & Pricing
                                </h2>
                            </div>

                            <div class="space-y-5 rounded-xl border bg-card p-4 sm:p-5">

                                <!-- Departure Dates / Deadline -->
                                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                                    <div class="space-y-2">
                                        <Label title="Select Departure Dates" required />

                                        <div
                                            class="flex min-h-10 flex-wrap items-center gap-2 rounded-md border bg-background p-2">
                                            <span v-for="date in selectedDates" :key="date"
                                                class="rounded-md bg-primary/10 px-2.5 py-1 text-xs font-medium text-primary">
                                                {{ date }}
                                            </span>

                                            <button type="button"
                                                class="inline-flex items-center gap-1 rounded-md border border-dashed px-2 py-1 text-xs text-muted-foreground hover:bg-muted"
                                                @click="addDepartureDate">
                                                <Plus class="size-3" />
                                                Add date
                                            </button>
                                        </div>

                                        <p class="text-xs text-muted-foreground">
                                            Select one or more departure dates
                                            for this tour.
                                        </p>
                                    </div>

                                    <div class="space-y-2">
                                        <Label title="Booking Deadline">
                                            <span class="text-xs font-normal italic text-muted-foreground">
                                                (Optional)
                                            </span>
                                        </Label>

                                        <Input v-model="bookingDeadline" type="date" class="h-10" />

                                        <p class="text-xs text-muted-foreground">
                                            Last date customers can book this tour.
                                        </p>
                                    </div>

                                </div>

                                <div class="border-t" />

                                <!-- Default Pricing -->
                                <div class="space-y-4">

                                    <div class="flex items-center gap-2">
                                        <PhilippinePeso class="size-4 text-primary" />

                                        <h3 class="text-sm font-semibold">
                                            Default Schedule Details
                                        </h3>

                                        <span class="rounded-full bg-muted px-2 py-0.5 text-[10px] font-medium">
                                            Default
                                        </span>
                                    </div>

                                    <!-- Pricing -->
                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                                        <div class="space-y-2">
                                            <Label title="Base Price" required />

                                            <Input v-model="defaultSchedule.base_price" type="number" min="0"
                                                placeholder="0.00" class="h-10" />
                                        </div>

                                        <div class="space-y-2">
                                            <Label title="Discounted Price">
                                                <span class="text-xs font-normal italic text-muted-foreground">
                                                    (Optional)
                                                </span>
                                            </Label>

                                            <Input v-model="defaultSchedule.discounted_price" type="number" min="0"
                                                placeholder="0.00" class="h-10" />
                                        </div>

                                    </div>

                                    <!-- Pax -->
                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                                        <div class="space-y-2">
                                            <Label title="Minimum Pax" required />

                                            <Input v-model="defaultSchedule.min_pax" type="number" min="1"
                                                placeholder="1" class="h-10" />
                                        </div>

                                        <div class="space-y-2">
                                            <Label title="Maximum Pax">
                                                <span class="text-xs font-normal italic text-muted-foreground">
                                                    (Optional)
                                                </span>
                                            </Label>

                                            <Input v-model="defaultSchedule.max_pax" type="number" min="1"
                                                placeholder="N/A" class="h-10" />
                                        </div>

                                    </div>

                                    <!-- Flight Details -->
                                    <div class="border-t pt-4">
                                        <div class="mb-4 flex items-center gap-2">
                                            <Plane class="size-4 text-primary" />

                                            <h3 class="text-sm font-semibold">
                                                Flight Information
                                            </h3>
                                        </div>

                                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                                            <div class="space-y-2">
                                                <Label title="Airline Name" required />

                                                <Input v-model="defaultSchedule.airline_name"
                                                    placeholder="e.g. Philippine Airlines" class="h-10" />
                                            </div>

                                            <div class="space-y-2">
                                                <Label title="Departure Flight No." required />

                                                <Input v-model="defaultSchedule.departure_flight_no"
                                                    placeholder="e.g. PR 300" class="h-10" />
                                            </div>

                                            <div class="space-y-2">
                                                <Label title="Return Flight No." required />

                                                <Input v-model="defaultSchedule.return_flight_no"
                                                    placeholder="e.g. PR 301" class="h-10" />
                                            </div>

                                        </div>

                                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">

                                            <div class="space-y-2">
                                                <Label title="Departure Time">
                                                    <span class="text-xs font-normal italic text-muted-foreground">
                                                        (Optional)
                                                    </span>
                                                </Label>

                                                <Input v-model="defaultSchedule.departure_time" type="time"
                                                    class="h-10" />
                                            </div>

                                            <div class="space-y-2">
                                                <Label title="Return Time">
                                                    <span class="text-xs font-normal italic text-muted-foreground">
                                                        (Optional)
                                                    </span>
                                                </Label>

                                                <Input v-model="defaultSchedule.return_time" type="time" class="h-10" />
                                            </div>

                                        </div>
                                    </div>

                                </div>

                            </div>
                        </section>

                        <!-- ================================= -->
                        <!-- SCHEDULES -->
                        <!-- ================================= -->

                        <section class="space-y-4">

                            <div
                                class="flex flex-wrap items-center justify-between gap-3 border-b-2 border-foreground py-2">

                                <div class="flex items-center gap-2">
                                    <CalendarCheck class="size-4" />

                                    <h2 class="text-sm font-bold uppercase">
                                        Schedules
                                    </h2>

                                    <span class="rounded-full bg-muted px-2 py-0.5 text-[10px] font-semibold">
                                        {{ schedules.length }}
                                    </span>
                                </div>

                                <div class="flex items-center gap-2">
                                    <Settings2 class="size-4 text-muted-foreground" />

                                    <Checkbox id="customize" v-model:checked="isCustomized" />

                                    <Label for="customize" title="Customize" />
                                </div>
                            </div>

                            <!-- No Departure Dates -->
                            <div v-if="!selectedDates.length"
                                class="flex min-h-44 flex-col items-center justify-center rounded-xl border border-dashed p-6 text-center">
                                <div class="mb-3 flex size-12 items-center justify-center rounded-xl bg-muted">
                                    <CalendarDays class="size-5 text-muted-foreground" />
                                </div>

                                <h3 class="text-sm font-semibold">
                                    No departure dates selected
                                </h3>

                                <p class="mt-1 text-xs text-muted-foreground">
                                    Select departure dates above to configure
                                    your tour schedules.
                                </p>
                            </div>

                            <!-- Customized Schedule -->
                            <div v-else-if="isCustomized" class="space-y-3">

                                <div class="rounded-lg border bg-muted/20 p-3">
                                    <div class="flex items-start gap-2">
                                        <Settings2 class="mt-0.5 size-4 shrink-0 text-primary" />

                                        <p class="text-xs leading-relaxed text-muted-foreground">
                                            Customized scheduling allows you
                                            to set different prices, passenger
                                            limits, and flight details for
                                            each departure date.
                                        </p>
                                    </div>
                                </div>

                                <article v-for="(schedule, index) in schedules" :key="schedule.departure_date"
                                    class="overflow-hidden rounded-xl border bg-card">

                                    <!-- Schedule Header -->
                                    <button type="button"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-4 text-left transition hover:bg-muted/30"
                                        @click="toggleSchedule(schedule.departure_date)">

                                        <div class="flex min-w-0 items-center gap-3">

                                            <div
                                                class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                                                <CalendarDays class="size-5" />
                                            </div>

                                            <div class="min-w-0 space-y-1">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <h3 class="text-sm font-semibold">
                                                        Departure {{ index + 1 }}
                                                    </h3>

                                                    <span
                                                        class="rounded-full bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">
                                                        Customized
                                                    </span>
                                                </div>

                                                <div
                                                    class="flex flex-wrap items-center gap-1.5 text-xs text-muted-foreground">
                                                    <span>{{ schedule.departure_date }}</span>

                                                    <ArrowRight class="size-3" />

                                                    <span>
                                                        Tour end date
                                                    </span>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="flex shrink-0 items-center gap-2">
                                            <div class="hidden text-right sm:block">
                                                <p class="text-xs text-muted-foreground">
                                                    Base Price
                                                </p>

                                                <p class="text-sm font-semibold tabular-nums">
                                                    ₱{{ Number(schedule.base_price).toLocaleString() }}
                                                </p>
                                            </div>

                                            <ChevronDown class="size-4 text-muted-foreground transition-transform"
                                                :class="{
                                                    'rotate-180': expandedSchedules.includes(schedule.departure_date)
                                                }" />
                                        </div>

                                    </button>

                                    <!-- Schedule Content -->
                                    <div v-if="expandedSchedules.includes(schedule.departure_date)"
                                        class="space-y-5 border-t bg-muted/10 p-4 sm:p-5">

                                        <!-- Date -->
                                        <div class="space-y-2">
                                            <Label :title="`Departure Date ${index + 1}`" required />

                                            <Input v-model="schedule.departure_date" type="date" class="h-9" />
                                        </div>

                                        <!-- Pricing -->
                                        <div class="space-y-3">
                                            <h4 class="text-xs font-bold uppercase tracking-wide text-muted-foreground">
                                                Pricing & Passenger Limits
                                            </h4>

                                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                                                <div class="space-y-2">
                                                    <Label title="Base Price" required />

                                                    <Input v-model="schedule.base_price" type="number" min="0"
                                                        class="h-9 text-sm" />
                                                </div>

                                                <div class="space-y-2">
                                                    <Label title="Discounted Price">
                                                        <span class="text-xs font-normal italic text-muted-foreground">
                                                            (Optional)
                                                        </span>
                                                    </Label>

                                                    <Input v-model="schedule.discounted_price" type="number" min="0"
                                                        class="h-9 text-sm" />
                                                </div>

                                            </div>

                                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                                                <div class="space-y-2">
                                                    <Label title="Minimum Pax" required />

                                                    <Input v-model="schedule.min_pax" type="number" min="1"
                                                        class="h-9 text-sm" />
                                                </div>

                                                <div class="space-y-2">
                                                    <Label title="Maximum Pax">
                                                        <span class="text-xs font-normal italic text-muted-foreground">
                                                            (Optional)
                                                        </span>
                                                    </Label>

                                                    <Input v-model="schedule.max_pax" type="number" min="1"
                                                        class="h-9 text-sm" />
                                                </div>

                                            </div>
                                        </div>

                                        <div class="border-t" />

                                        <!-- Flight Details -->
                                        <div class="space-y-3">

                                            <div class="flex items-center gap-2">
                                                <Plane class="size-4 text-primary" />

                                                <h4
                                                    class="text-xs font-bold uppercase tracking-wide text-muted-foreground">
                                                    Flight Information
                                                </h4>
                                            </div>

                                            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                                                <div class="space-y-2">
                                                    <Label title="Airline Name" required />

                                                    <Input v-model="schedule.airline_name" placeholder="Airline name"
                                                        class="h-9 text-sm" />
                                                </div>

                                                <div class="space-y-2">
                                                    <Label title="Departure Flight No." required />

                                                    <Input v-model="schedule.departure_flight_no"
                                                        placeholder="e.g. PR 300" class="h-9 text-sm" />
                                                </div>

                                                <div class="space-y-2">
                                                    <Label title="Return Flight No." required />

                                                    <Input v-model="schedule.return_flight_no" placeholder="e.g. PR 301"
                                                        class="h-9 text-sm" />
                                                </div>

                                            </div>

                                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                                                <div class="space-y-2">
                                                    <Label title="Departure Time">
                                                        <span class="text-xs font-normal italic text-muted-foreground">
                                                            (Optional)
                                                        </span>
                                                    </Label>

                                                    <Input v-model="schedule.departure_time" type="time" class="h-9" />
                                                </div>

                                                <div class="space-y-2">
                                                    <Label title="Return Time">
                                                        <span class="text-xs font-normal italic text-muted-foreground">
                                                            (Optional)
                                                        </span>
                                                    </Label>

                                                    <Input v-model="schedule.return_time" type="time" class="h-9" />
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                </article>
                            </div>

                            <!-- Default Schedule Display -->
                            <div v-else class="space-y-3">
                                <div class="rounded-lg border bg-muted/20 p-3">
                                    <p class="text-xs leading-relaxed text-muted-foreground">
                                        All departure dates will use the default
                                        pricing, passenger limits, and flight
                                        information configured above.
                                    </p>
                                </div>

                                <div v-for="(date, index) in selectedDates" :key="date"
                                    class="flex items-center justify-between gap-3 rounded-xl border bg-card p-4">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <div
                                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-muted">
                                            <CalendarDays class="size-5 text-muted-foreground" />
                                        </div>

                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold">
                                                Departure {{ index + 1 }}
                                            </p>

                                            <p class="text-xs text-muted-foreground">
                                                {{ date }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-sm font-semibold">
                                            ₱{{ Number(defaultSchedule.base_price).toLocaleString() }}
                                        </p>

                                        <p class="text-[10px] text-muted-foreground">
                                            Default pricing
                                        </p>
                                    </div>
                                </div>
                            </div>

                        </section>

                    </div>
                </FormField>
            </FormBody>
        </FormMain>

        <ScrollToTopButton />
    </AppLayout>
</template>
