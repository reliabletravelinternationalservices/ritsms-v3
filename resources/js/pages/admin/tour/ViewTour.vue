<script setup lang="ts">
import { computed, ref } from 'vue'
import { Head } from '@inertiajs/vue3'

import AppLayout from '@/layouts/AppLayout.vue'
import AppImage from '@/components/AppImage.vue'

import type { BreadcrumbItem } from '@/types'
import type { TourViewData } from '@/types/tour'

import { truncateText } from '@/lib/utils'

import {
    Eye,
    Globe,
    Pencil,
    CalendarDays,
    Hotel,
    MapPinned,
    Tags,
    EyeOff,
    CalendarCheck,
    ChevronRight,
} from '@lucide/vue'

import { Button } from '@/components/ui/button'

import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from '@/components/ui/card'

import StatusModal from '@/components/tour-view/modal/StatusModal.vue'
import { useTourViewSection } from '@/composables/tour/tour-view/useTourViewSection'
import MainBody from '@/components/tour-view/MainBody.vue'
import { useTourStatusModal } from '@/composables/tour/tour-view/useTourStatusModal'
import HeaderSection from '@/components/tour-view/HeaderSection.vue'
import TourPreviewSection from '@/components/tour-view/TourPreviewSection.vue'
import TourInformationSection from '@/components/tour-view/TourInformationSection.vue'
import TourMediaAssetSection from '@/components/tour-view/TourMediaAssetSection.vue'
import TourItinerarySection from '@/components/tour-view/TourItinerarySection.vue'
import EditItineraryModal from '@/components/tour-view/modal/EditItineraryModal.vue'

interface Props {
    tour: TourViewData
}

const props = defineProps<Props>()

// --------------------------------------------------
// BREADCRUMBS
// --------------------------------------------------

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Tour Management',
        href: route('admin.tours.index'),
    },
    {
        title: truncateText(props.tour.name),
        href: route('admin.tours.view.index', {
            tour: props.tour.id,
        }),
    },
]

// --------------------------------------------------
// TOUR STATUS
// --------------------------------------------------

const {
    currentStatus,
    showStatusModal,
    loadingUpdateStatus,
    openStatusModal,
    updateStatus,
} = useTourStatusModal()

// --------------------------------------------------
// ACTIVE SECTION
// --------------------------------------------------

const {
    sections,
    currentSection,
    activeSection,
} = useTourViewSection()

// --------------------------------------------------
// FORMATTERS
// --------------------------------------------------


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
// DUMMY HOTELS
// --------------------------------------------------

const hotelContent = ref(`
    <h2>Accommodation Information</h2>
    <p>Enjoy a relaxing stay at our selected beachfront accommodation.</p>
    <ul>
        <li>Comfortable air-conditioned rooms</li>
        <li>Daily breakfast</li>
        <li>Swimming pool access</li>
        <li>Free Wi-Fi</li>
        <li>Convenient beach access</li>
    </ul>
    <p><strong>Note:</strong> Hotel accommodation is subject to availability and confirmation.</p>
`)

const hotels = ref([
    {
        id: 1,
        name: 'Henann Resort',
        location: 'Station 2, Boracay Island',
        category: '4-Star Resort',
        images: [
            'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=900',
            'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=900',
            'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=900',
        ],
    },
])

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

// --------------------------------------------------
// DUMMY DESTINATIONS
// --------------------------------------------------

const destinations = ref([
    {
        id: 1,
        name: 'Philippines',
        code: 'PH',
        children: [
            { id: 11, name: 'Boracay Island' },
            { id: 12, name: 'Manila' },
            { id: 13, name: 'Cebu' },
            { id: 14, name: 'Palawan' },
        ],
    },
    {
        id: 2,
        name: 'Japan',
        code: 'JP',
        children: [
            { id: 21, name: 'Tokyo' },
            { id: 22, name: 'Osaka' },
            { id: 23, name: 'Kyoto' },
        ],
    },
])

// --------------------------------------------------
// DUMMY BADGES
// --------------------------------------------------

const badges = ref([
    { id: 1, label: 'VALID FOR FOREIGN ONLY', color: 'amber' },
    { id: 2, label: 'SALE', color: 'rose' },
    { id: 3, label: 'BEST SELLER', color: 'emerald' },
    { id: 4, label: 'LIMITED SLOTS', color: 'blue' },
    { id: 5, label: 'ISLAND ESCAPE', color: 'violet' },
])

const badgeColor = (color: string) => {
    const colors: Record<string, string> = {
        amber: 'bg-amber-100 text-amber-800 dark:bg-amber-950/50 dark:text-amber-300',
        rose: 'bg-rose-100 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300',
        emerald: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300',
        blue: 'bg-blue-100 text-blue-700 dark:bg-blue-950/50 dark:text-blue-300',
        violet: 'bg-violet-100 text-violet-700 dark:bg-violet-950/50 dark:text-violet-300',
    }

    return colors[color] ?? 'bg-muted text-muted-foreground'
}

</script>

<template>

    <Head :title="`${tour.name} - Tour Details`" />

    <AppLayout :breadcrumbs="breadcrumbs">

        <MainBody>

            <!-- ====================================== -->
            <!-- PAGE HEADER -->
            <!-- ====================================== -->

            <HeaderSection :status="tour.status" @open-status-modal="openStatusModal" />

            <!-- ====================================== -->
            <!-- ALWAYS VISIBLE TOUR PREVIEW -->
            <!-- ====================================== -->

            <TourPreviewSection :tour="tour" />

            <!-- ====================================== -->
            <!-- SECTION NAVIGATION -->
            <!-- ====================================== -->

            <Card class="sticky top-2 z-30 border-border/70 shadow-sm">
                <CardContent class="p-2">

                    <div class="flex gap-1 overflow-x-auto scrollbar-thin">

                        <Button v-for="section in sections" :key="section.id"
                            :variant="activeSection === section.id ? 'default' : 'ghost'" size="sm"
                            class="h-auto min-h-10 shrink-0 gap-2 px-3 py-2" :class="activeSection === section.id
                                ? 'bg-amber-600 text-white hover:bg-amber-700 dark:bg-amber-600 dark:hover:bg-amber-700'
                                : 'text-muted-foreground'" @click="activeSection = section.id">
                            <component :is="section.icon" class="size-4" />
                            <span>{{ section.label }}</span>
                        </Button>

                    </div>
                </CardContent>
            </Card>

            <!-- ====================================== -->
            <!-- ACTIVE SECTION HEADER -->
            <!-- ====================================== -->

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <component :is="currentSection.icon" class="size-5 text-amber-600" />

                        <h2 class="text-lg font-bold tracking-tight">
                            {{ currentSection.label }}
                        </h2>
                    </div>

                    <p class="mt-1 text-sm text-muted-foreground">
                        {{ currentSection.description }}
                    </p>
                </div>
            </div>

            <!-- ====================================== -->
            <!-- 01. TOUR INFORMATION -->
            <!-- ====================================== -->

            <TourInformationSection v-if="activeSection === 'information'" :tour="tour" />

            <!-- ====================================== -->
            <!-- 02. MEDIA ASSETS -->
            <!-- ====================================== -->

            <TourMediaAssetSection v-else-if="activeSection === 'assets'" />

            <!-- ====================================== -->
            <!-- 03. ITINERARY -->
            <!-- ====================================== -->

            <TourItinerarySection v-else-if="activeSection === 'itinerary'" :itinerary="tour.itinerary" />

            <!-- ====================================== -->
            <!-- 04. HOTELS -->
            <!-- ====================================== -->

            <Card v-else-if="activeSection === 'hotels'" class="overflow-hidden border-border/70 shadow-sm">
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

                    <Button variant="outline" size="sm" class="gap-2">
                        <Pencil class="size-4" />
                        Edit Hotels
                    </Button>
                </CardHeader>

                <CardContent class="space-y-5 p-4 md:p-6">
                    <div v-if="hotelContent" class="prose prose-sm max-w-none dark:prose-invert"
                        v-html="hotelContent" />

                    <div v-for="hotel in hotels" :key="hotel.id" class="space-y-3 border-t pt-5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h3 class="font-semibold">{{ hotel.name }}</h3>
                                <p class="text-xs text-muted-foreground">
                                    {{ hotel.location }}
                                </p>
                            </div>

                            <span
                                class="rounded-md bg-emerald-100 px-2.5 py-1 text-xs font-medium text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300">
                                {{ hotel.category }}
                            </span>
                        </div>

                        <div v-if="hotel.images.length" class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                            <div v-for="(image, index) in hotel.images" :key="index"
                                class="aspect-[4/3] overflow-hidden rounded-xl bg-muted">
                                <AppImage :src="image" :alt="`${hotel.name} image ${index + 1}`"
                                    class="size-full object-cover" />
                            </div>
                        </div>

                        <p v-else class="text-xs italic text-muted-foreground">
                            No hotel images available.
                        </p>
                    </div>
                </CardContent>
            </Card>

            <!-- ====================================== -->
            <!-- 05. SCHEDULES -->
            <!-- ====================================== -->

            <Card v-else-if="activeSection === 'schedules'" class="overflow-hidden border-border/70 shadow-sm">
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

                    <Button variant="outline" size="sm" class="gap-2">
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

            <!-- ====================================== -->
            <!-- 06. DESTINATIONS -->
            <!-- ====================================== -->

            <Card v-else-if="activeSection === 'destinations'" class="overflow-hidden border-border/70 shadow-sm">
                <CardHeader class="flex flex-row items-center justify-between border-b">
                    <CardTitle class="flex items-center gap-3 text-base">
                        <span
                            class="flex size-10 items-center justify-center rounded-lg bg-sky-100 text-sky-700 dark:bg-sky-950/50 dark:text-sky-400">
                            <MapPinned class="size-5" />
                        </span>
                        <div>
                            <p>Tour Destinations</p>
                            <p class="text-xs font-normal text-muted-foreground">
                                Parent destinations and connected locations.
                            </p>
                        </div>
                    </CardTitle>

                    <Button variant="outline" size="sm" class="gap-2">
                        <Pencil class="size-4" />
                        Edit Destinations
                    </Button>
                </CardHeader>

                <CardContent class="space-y-4 p-4 md:p-6">
                    <div v-for="destination in destinations" :key="destination.id" class="rounded-xl border p-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span
                                class="flex items-center gap-2 rounded-lg bg-sky-100 px-3 py-2 text-sm font-semibold text-sky-800 dark:bg-sky-950/50 dark:text-sky-300">
                                <Globe class="size-4" />
                                {{ destination.name }}
                            </span>

                            <span class="text-[10px] font-semibold text-muted-foreground">
                                {{ destination.code }}
                            </span>
                        </div>

                        <div class="ml-5 mt-3 border-l-2 border-dashed border-sky-300 pl-4 dark:border-sky-900">
                            <div class="flex flex-wrap gap-2">
                                <span v-for="child in destination.children" :key="child.id"
                                    class="inline-flex items-center gap-1 rounded-md border bg-muted/40 px-3 py-1.5 text-xs font-medium">
                                    <ChevronRight class="size-3 text-muted-foreground" />
                                    {{ child.name }}
                                </span>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- ====================================== -->
            <!-- 07. BADGES -->
            <!-- ====================================== -->

            <Card v-else-if="activeSection === 'badges'" class="overflow-hidden border-border/70 shadow-sm">
                <CardHeader class="flex flex-row items-center justify-between border-b">
                    <CardTitle class="flex items-center gap-3 text-base">
                        <span
                            class="flex size-10 items-center justify-center rounded-lg bg-amber-100 text-amber-700 dark:bg-amber-950/50 dark:text-amber-400">
                            <Tags class="size-5" />
                        </span>
                        <div>
                            <p>Badges & Labels</p>
                            <p class="text-xs font-normal text-muted-foreground">
                                Promotional and classification labels.
                            </p>
                        </div>
                    </CardTitle>

                    <Button variant="outline" size="sm" class="gap-2">
                        <Pencil class="size-4" />
                        Edit Badges
                    </Button>
                </CardHeader>

                <CardContent class="p-4 md:p-6">
                    <div class="flex flex-wrap gap-2">
                        <span v-for="badge in badges" :key="badge.id"
                            class="inline-flex items-center gap-2 rounded-md px-3 py-2 text-xs font-semibold tracking-wide"
                            :class="badgeColor(badge.color)">
                            <Tags class="size-3.5" />
                            {{ badge.label }}
                        </span>
                    </div>

                    <p v-if="!badges.length" class="text-sm italic text-muted-foreground">
                        No badges assigned to this tour.
                    </p>
                </CardContent>
            </Card>

        </MainBody>

        <!-- ====================================== -->
        <!-- MODALS -->
        <!-- ====================================== -->

        <StatusModal v-model:open="showStatusModal" :status="currentStatus" :loading="loadingUpdateStatus"
            @save="updateStatus(tour.id, $event)" />

        <!-- Connect existing and future modals here -->

    </AppLayout>
</template>
