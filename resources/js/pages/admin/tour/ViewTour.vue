<script setup lang="ts">
import { ref } from 'vue'
import { Head } from '@inertiajs/vue3'

import AppLayout from '@/layouts/AppLayout.vue'

import type { BreadcrumbItem } from '@/types'
import type { TourViewData } from '@/types/tour'

import { truncateText } from '@/lib/utils'

import {
    Globe,
    Pencil,
    MapPinned,
    Tags,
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
import TourHotelAccommodationSection from '@/components/tour-view/TourHotelAccommodationSection.vue'
import TourScheduleSection from '@/components/tour-view/TourScheduleSection.vue'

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
    activeSection,
} = useTourViewSection()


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
            <!-- 01. TOUR INFORMATION -->
            <!-- ====================================== -->

            <TourInformationSection v-if="activeSection === 'information'" :tour="tour" />

            <!-- ====================================== -->
            <!-- 02. MEDIA ASSETS -->
            <!-- ====================================== -->

            <TourMediaAssetSection v-else-if="activeSection === 'assets'" :tour-id="tour.id"
                :gallery="tour.galleryAsset" :video="tour.videoAsset" />

            <!-- ====================================== -->
            <!-- 03. ITINERARY -->
            <!-- ====================================== -->

            <TourItinerarySection v-else-if="activeSection === 'itinerary'" :itinerary="tour.itinerary"
                :tour-id="tour.id" />

            <!-- ====================================== -->
            <!-- 04. HOTELS -->
            <!-- ====================================== -->
            <TourHotelAccommodationSection v-else-if="activeSection === 'hotels'" :tour-id="tour.id"
                :hotel="tour.hotel" />

            <!-- ====================================== -->
            <!-- 05. SCHEDULES -->
            <!-- ====================================== -->

            <TourScheduleSection v-else-if="activeSection === 'schedules'" :tour-id="tour.id" />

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
