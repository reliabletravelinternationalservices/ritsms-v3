<script setup lang="ts">
import { computed, ref } from 'vue'
import { Head } from '@inertiajs/vue3'

import AppLayout from '@/layouts/AppLayout.vue'
import AppImage from '@/components/AppImage.vue'

import type { BreadcrumbItem } from '@/types'
import type { TourViewData } from '@/types/tour'

import { truncateText } from '@/lib/utils'
import { useTourView } from '@/composables/tour/useTourView'

import {
    Eye,
    Edit,
    Archive,
    FilePen,
    Globe,
    GlobeLock,
    Clock,
    StickyNote,
    CalendarClock,
    MapPin,
    Timer,
    Pencil,
    Check,
    X,
    Info,
    BookOpen,
    Plus,
    CalendarDays,
    History,
    Hash,
    Plane,
    Image as ImageIcon,
    Video,
    Play,
    Hotel,
    MapPinned,
    Tags,
    EyeOff,
    Camera,
    CalendarCheck,
    Map,
    ChevronRight,
    LayoutDashboard,
} from '@lucide/vue'

import { Button } from '@/components/ui/button'

import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from '@/components/ui/card'

import StatusModal from '@/components/tour-view/modal/StatusModal.vue'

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
    statusType,
    statusConfig,
    showStatusModal,
    loadingUpdateStatus,
    openStatusModal,
    updateStatus,
} = useTourView(props.tour)

// --------------------------------------------------
// ACTIVE SECTION
// --------------------------------------------------

type TourSection =
    | 'information'
    | 'assets'
    | 'itinerary'
    | 'hotels'
    | 'schedules'
    | 'destinations'
    | 'badges'

const activeSection = ref<TourSection>('information')

const sections = [
    {
        id: 'information',
        label: 'Information',
        description: 'Tour details and policies',
        icon: LayoutDashboard,
    },
    {
        id: 'assets',
        label: 'Assets',
        description: 'Images and video',
        icon: ImageIcon,
    },
    {
        id: 'itinerary',
        label: 'Itinerary',
        description: 'Daily tour activities',
        icon: Map,
    },
    {
        id: 'hotels',
        label: 'Hotels',
        description: 'Accommodation details',
        icon: Hotel,
    },
    {
        id: 'schedules',
        label: 'Schedules',
        description: 'Departure dates',
        icon: CalendarCheck,
    },
    {
        id: 'destinations',
        label: 'Destinations',
        description: 'Connected locations',
        icon: MapPinned,
    },
    {
        id: 'badges',
        label: 'Badges',
        description: 'Labels and classifications',
        icon: Tags,
    },
] as const

const currentSection = computed(() =>
    sections.find(section => section.id === activeSection.value)!
)

// --------------------------------------------------
// MODALS
// --------------------------------------------------

const showDeadlineModal = ref(false)
const showNotesModal = ref(false)

const openSectionEditor = (section: TourSection) => {
    // Connect the corresponding edit modal here.
    console.log('Edit section:', section)
}

// --------------------------------------------------
// FORMATTERS
// --------------------------------------------------

const capitalize = (value: string | null | undefined) => {
    if (!value) return 'Not specified'

    return value
        .replaceAll('_', ' ')
        .replace(/\b\w/g, char => char.toUpperCase())
}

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

const formatDateTime = (date: string | null | undefined) => {
    if (!date) return 'Not available'

    const parsedDate = new Date(date)

    if (Number.isNaN(parsedDate.getTime())) return 'Not available'

    return new Intl.DateTimeFormat('en-PH', {
        dateStyle: 'medium',
        timeStyle: 'short',
    }).format(parsedDate)
}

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

// --------------------------------------------------
// DUMMY ITINERARY
// --------------------------------------------------

const itineraryContent = ref(`
    <h2>Day 1 – Arrival and Island Exploration</h2>
    <p>Welcome to the Philippines! Upon arrival, meet our representative and transfer to your hotel.</p>
    <ul>
        <li>Airport arrival assistance</li>
        <li>Hotel check-in</li>
        <li>Free time to explore the island</li>
        <li>Welcome dinner</li>
    </ul>
    <h2>Day 2 – Island Hopping Adventure</h2>
    <p>Enjoy a full day of island hopping and discover beautiful beaches and crystal-clear waters.</p>
    <ul>
        <li>Breakfast at the hotel</li>
        <li>Island hopping tour</li>
        <li>Snorkeling activities</li>
        <li>Lunch by the beach</li>
    </ul>
    <h2>Day 3 – Leisure and Departure</h2>
    <p>Enjoy your breakfast and free time before your scheduled transfer to the airport.</p>
`)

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

// --------------------------------------------------
// ACTIONS
// --------------------------------------------------

const openDeadlineModal = () => {
    showDeadlineModal.value = true
}

const openNotesModal = () => {
    showNotesModal.value = true
}
</script>

<template>

    <Head :title="`${tour.name} - Tour Details`" />

    <AppLayout :breadcrumbs="breadcrumbs">

        <div class="mx-auto w-full max-w-[1600px] space-y-5 p-4 md:p-6 text-foreground">

            <!-- ====================================== -->
            <!-- PAGE HEADER -->
            <!-- ====================================== -->

            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-xl font-bold tracking-tight md:text-2xl">
                        Tour Details
                    </h1>
                    <p class="text-sm text-muted-foreground">
                        Manage and review tour information.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <Button variant="outline" size="sm" class="gap-2">
                        <Eye class="size-4" />
                        Preview
                    </Button>

                    <Button variant="outline" size="sm" class="gap-2">
                        <Edit class="size-4" />
                        Edit Tour
                    </Button>

                    <Button variant="outline" size="sm"
                        class="gap-2 border-orange-200 text-orange-600 hover:bg-orange-50 hover:text-orange-700 dark:border-orange-900 dark:hover:bg-orange-950/30">
                        <Archive class="size-4" />
                        Archive
                    </Button>

                    <Button variant="outline" size="sm" :class="statusConfig.color" @click="openStatusModal">
                        <FilePen v-if="statusType === 'draft'" class="size-4" />
                        <GlobeLock v-else-if="statusType === 'private'" class="size-4" />
                        <Globe v-else class="size-4" />
                        {{ statusConfig.label }}
                    </Button>
                </div>
            </div>

            <!-- ====================================== -->
            <!-- ALWAYS VISIBLE TOUR PREVIEW -->
            <!-- ====================================== -->

            <Card class="overflow-hidden border-border/70 shadow-sm">
                <CardContent
                    class="bg-gradient-to-br from-amber-50/70 via-background to-background p-4 dark:from-amber-950/15 md:p-6">
                    <div class="grid gap-5 md:grid-cols-[240px_1fr]">

                        <!-- THUMBNAIL -->

                        <div
                            class="group relative aspect-[16/10] overflow-hidden rounded-xl bg-muted shadow-sm ring-1 ring-amber-500/20">
                            <AppImage :src="tour.thumbnail?.url"
                                :alt="tour.thumbnail?.alt_text || tour.thumbnail?.file_name"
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

            <div v-if="activeSection === 'information'" class="space-y-5">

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

                            <Button variant="ghost" size="icon" title="Edit booking deadline"
                                @click="openDeadlineModal">
                                <Pencil class="size-4" />
                            </Button>
                        </CardHeader>

                        <CardContent class="pt-5">
                            <p class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                                Selling Until
                            </p>

                            <p class="mt-2 text-2xl font-bold tracking-tight">
                                {{ formatDate(tour.booking_deadline) }}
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

                            <Button variant="ghost" size="icon" title="Edit admin notes" @click="openNotesModal">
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
                                        <span class="flex size-9 items-center justify-center rounded-lg"
                                            :class="section.color">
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
                                    <div v-if="section.content"
                                        class="prose prose-sm max-w-none break-words dark:prose-invert"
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

            <!-- ====================================== -->
            <!-- 02. MEDIA ASSETS -->
            <!-- ====================================== -->

            <Card v-else-if="activeSection === 'assets'" class="overflow-hidden border-border/70 shadow-sm">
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

                    <Button variant="outline" size="sm" class="gap-2" @click="openSectionEditor('assets')">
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
                        <div v-for="asset in mediaAssets" :key="asset.id"
                            class="overflow-hidden rounded-xl border bg-muted">
                            <div class="aspect-[4/3]">
                                <AppImage :src="asset.url" :alt="asset.name" class="size-full object-cover" />
                            </div>
                            <div class="p-2.5">
                                <p class="truncate text-xs font-medium">
                                    {{ asset.name }}
                                </p>
                                <span v-if="asset.featured"
                                    class="mt-1 inline-block text-[10px] font-semibold text-amber-600">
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
                                <AppImage :src="videoTour.thumbnail" :alt="videoTour.title"
                                    class="size-full object-cover" />
                                <div class="absolute inset-0 flex items-center justify-center bg-black/30">
                                    <span
                                        class="flex size-12 items-center justify-center rounded-full bg-white/90 text-black">
                                        <Play class="ml-0.5 size-5 fill-current" />
                                    </span>
                                </div>
                                <span
                                    class="absolute bottom-2 right-2 rounded bg-black/70 px-2 py-1 text-[10px] text-white">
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

            <!-- ====================================== -->
            <!-- 03. ITINERARY -->
            <!-- ====================================== -->

            <Card v-else-if="activeSection === 'itinerary'" class="overflow-hidden border-border/70 shadow-sm">
                <CardHeader class="flex flex-row items-center justify-between border-b">
                    <CardTitle class="flex items-center gap-3 text-base">
                        <span
                            class="flex size-10 items-center justify-center rounded-lg bg-blue-100 text-blue-700 dark:bg-blue-950/50 dark:text-blue-400">
                            <Map class="size-5" />
                        </span>
                        <div>
                            <p>Tour Itinerary</p>
                            <p class="text-xs font-normal text-muted-foreground">
                                Detailed day-to-day activities.
                            </p>
                        </div>
                    </CardTitle>

                    <Button variant="outline" size="sm" class="gap-2" @click="openSectionEditor('itinerary')">
                        <Pencil class="size-4" />
                        Edit Itinerary
                    </Button>
                </CardHeader>

                <CardContent class="p-4 md:p-6">
                    <div v-if="itineraryContent"
                        class="prose prose-sm max-w-none break-words dark:prose-invert prose-headings:font-semibold prose-h2:mt-5 prose-h2:border-b prose-h2:pb-2"
                        v-html="itineraryContent" />
                    <div v-else class="rounded-lg bg-muted/40 p-4 text-sm italic text-muted-foreground">
                        No itinerary content provided.
                    </div>
                </CardContent>
            </Card>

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

                    <Button variant="outline" size="sm" class="gap-2" @click="openSectionEditor('hotels')">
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

                    <Button variant="outline" size="sm" class="gap-2" @click="openSectionEditor('schedules')">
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

                    <Button variant="outline" size="sm" class="gap-2" @click="openSectionEditor('destinations')">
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

                    <Button variant="outline" size="sm" class="gap-2" @click="openSectionEditor('badges')">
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

        </div>

        <!-- ====================================== -->
        <!-- MODALS -->
        <!-- ====================================== -->

        <StatusModal v-model:open="showStatusModal" :status="statusType" :loading="loadingUpdateStatus"
            @save="updateStatus" />

        <!-- Connect existing and future modals here -->

    </AppLayout>
</template>
