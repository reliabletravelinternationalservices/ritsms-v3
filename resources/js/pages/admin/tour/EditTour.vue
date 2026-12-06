<script setup lang="ts">
// import TourTable from '@/components/table/tour/TourTable.vue';
import TourForm from '@/components/form/tour/TourForm.vue';
import PublishStatusDropdown, { PublishStatus } from '@/components/PublishStatusDropdown.vue';
import ScrollToTopButton from '@/components/ScrollToTopButton.vue';
import Button from '@/components/ui/button/Button.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { useTourFormStore } from '@/stores/tourForm';
import { BreadcrumbItem } from '@/types';
import { Tour, TourWithRelationshipTables } from '@/types/tour';
import { Icon } from '@iconify/vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { provide, ref, watch } from 'vue';
import { toast } from 'vue-sonner';
import { useReferenceDataStore } from '@/stores/referenceData'
import { useAlertDialog } from '@/composables/useAlertDialog';
import { isFile } from '@/lib/utils';
import FormMain from '@/components/form/tour/FormMain.vue';
import FormHeader from '@/components/form/tour/FormHeader.vue';
import { DotIcon } from '@lucide/vue';
import FormNav from '@/components/form/tour/FormNav.vue';
import FormBody from '@/components/form/tour/FormBody.vue';
import NavButton from '@/components/form/tour/button/NavButton.vue';
import FormField from '@/components/form/tour/FormField.vue';
import OverviewSection from '@/components/form/tour/section/OverviewSection.vue';
import { TOUR_SECTION, TourSection, TourSectionState, useSectionState } from '@/provider/form/tour/tour-form-section-provider';
import { OverviewFormKey } from '@/provider/form/tour/tour-overview-provider';
import { Overview } from '@/types/form/tour';



const props = defineProps<{
    tour: TourWithRelationshipTables;
    countries: {
        id: number,
        name: string
    }[],
}>()

// const isSaving = ref(false)
// const isReseting = ref(false)
// const isChangingStatus = ref(false)
// const tourForm = useTourFormStore()
const referenceData = useReferenceDataStore()

const {
    setCountries
} = referenceData

// const {
//     syncMediaOrder,
//     clearErrors,
//     clearForm,
//     setErrors,


//     fillOverview,
//     fillItinerary,
//     fillRoute,
//     fillHotel,
//     fillSchedule,
//     fillAsset,
//     setInitialFormSnapshot,
//     getOldFormValue,
//     addFormValue,
// } = tourForm

setCountries(props.countries)

// function fillTourForm(tour: TourWithRelationshipTables) {
//     clearForm()
//     fillOverview(tour)
//     fillItinerary(tour.itineraries)
//     fillRoute(tour.routes)
//     fillHotel(tour.hotels)
//     fillSchedule(tour.departures)
//     fillAsset(tour.media)
//     setInitialFormSnapshot(JSON.stringify(tourForm.form))
// }

// watch(
//     () => props.tour.id,
//     () => {
//         const tour = props.tour

//         if (!tour) return

//         fillTourForm(tour)
//     },
//     { immediate: true }
// )


const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Tour Management',
        href: route('admin.tours'),
    },
    {
        title: 'Edit',
        href: route('admin.tours.edit.index', { tour: props.tour }),
    },
    {
        title: props.tour.name,
        href: '',
    },
];



// function saveTourChanges() {
//     isSaving.value = true
//     syncMediaOrder()

//     const formData = new FormData()

//     formData.append(
//         'overview',
//         JSON.stringify(tourForm.transformOverview())
//     )

//     formData.append(
//         'itineraries',
//         JSON.stringify(tourForm.transformItinerary())
//     )

//     formData.append(
//         'routes',
//         JSON.stringify(tourForm.transformRoute())
//     )

//     formData.append(
//         'hotels',
//         JSON.stringify(tourForm.transformHotel())
//     )

//     formData.append(
//         'schedules',
//         JSON.stringify(tourForm.transformSchedules())
//     )

//     // IMAGES
//     tourForm.form.assets.images.forEach((image) => {
//         if (isFile(image)) {
//             formData.append('images[]', image)
//         }
//     })

//     if (tourForm.form.assets.mediaOrder.length) {
//         formData.append(
//             'media_order',
//             JSON.stringify(tourForm.form.assets.mediaOrder)
//         )
//     }

//     if (tourForm.form.assets.video && isFile(tourForm.form.assets.video)) {
//         formData.append('video', tourForm.form.assets.video)
//     }

//     formData.append(
//         'removed_media_ids',
//         JSON.stringify(tourForm.form.assets.removedMediaIds)
//     )



//     // Laravel method spoofing
//     formData.append('_method', 'PUT')

//     router.post(
//         route('admin.tours.update', {
//             tour: props.tour.id,
//         }),
//         formData,
//         {
//             forceFormData: true,
//             preserveState: 'errors',
//             preserveScroll: true,

//             onFinish: () => {
//                 isSaving.value = false
//             },

//             onError: (errors) => {
//                 setErrors(errors)

//                 toast.error(
//                     'Failed to save the tour. Please check the form.'
//                 )
//             },

//             onSuccess: () => {
//                 clearErrors()
//                 clearForm()
//                 toast.success(
//                     'Tour saved successfully.'
//                 )
//                 router.reload({
//                     only: ['tour'],
//                     onSuccess: (page) => fillTourForm(page.props.tour as TourWithRelationshipTables),
//                 })
//             },
//         },
//     )
// }



// function restoreOldValue() {
//     clearForm()
//     const oldForm = getOldFormValue()
//     addFormValue(oldForm)
// }


// function resetFormChanges() {
//     const { alertDialog } = useAlertDialog()
//     alertDialog({
//         variant: 'warning',
//         title: 'Reset Changes',
//         description: 'All your changes will be gone. Are you sure you want to reset?',
//         confirmText: 'Reset',
//         onConfirm: () => {
//             isReseting.value = true
//             restoreOldValue()
//             isReseting.value = false

//         }
//     })
// }

// function updateStatus(status: PublishStatus) {
//     isChangingStatus.value = true

//     const formData = new FormData()

//     formData.append('state', status.state)
//     formData.append('visibility', status.visibility)

//     router.patch(route('admin.tours.update.status', {
//         tour: props.tour.id,
//     }),
//         formData,
//         {
//             onBefore: () => {
//                 saveTourChanges()
//             },
//             onFinish: () => {
//                 isChangingStatus.value = false
//             },
//             onError: () => {
//                 toast.error(
//                     'Failed to change tour status.'
//                 )
//             },

//             onSuccess: () => {
//                 clearErrors()

//                 toast.success(
//                     'Tour status changed.'
//                 )
//                 router.reload({
//                     only: ['tour'],
//                 })
//             },
//         }
//     );
// }

// FORM SECTION PROVIDER
const section = ref<TourSection>(TOUR_SECTION.OVERVIEW)

function setSection(value: TourSection) {
    section.value = value
}
function isActive(value: TourSection) {
    return section.value === value
}


provide(TourSectionState, {
    section,
    setSection,
    isActive,
})
// =================

// FORM OVERVIEW PROVIDER
const form = useForm<Overview>({
    name: '',
    badge: '',
    description: '',
    highlights: '',
    terms_and_conditions: '',
    visibility: 'private',
    state: 'draft',
    inclusions: '',
    exclusions: '',
    category: 'domestic',
    duration: '',
    itinerary_type: 'round_trip',
    booking_deadline: '',
})

function fill() {
    const current = props.tour as Tour

    const overview: Overview = {
        name: current.name,
        badge: current.badge ?? '',
        description: current.description ?? '',
        highlights: current.highlights ?? '',
        terms_and_conditions: current.terms_and_conditions ?? '',
        visibility: current.visibility,
        state: current.state,
        inclusions: current.inclusions ?? '',
        exclusions: current.exclusions ?? '',
        category: current.category,
        duration: String(current.duration),
        itinerary_type: current.itinerary_type,
        booking_deadline: current.booking_deadline ?? '',
    }

    form.defaults(overview)
    form.reset()
}

fill()

provide(OverviewFormKey, {
    form,
    fill,
})

</script>


<template>

    <Head title="Edit Tour" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <FormMain>
            <FormHeader>
                <!-- <div class="item-start flex items-center gap-2 text-sm text-muted-foreground">
                    <DotIcon class="size-12" />
                    {{ tourForm.hasChanges ? 'Unsaved changes' : 'All changes saved' }}
                </div> -->

                <!-- <Button variant="outline" class="flex items-center gap-2"
                    :disabled="isReseting || isSaving || isChangingStatus || !tourForm.hasChanges"
                    @click="resetFormChanges">
                    <Icon v-if="isReseting" icon="lucide:loader-2" class="size-4 animate-spin" />

                    <Icon v-else icon="lucide:rotate-ccw" class="size-4" />

                    <span class="hidden sm:inline">
                        {{ isReseting ? 'Resetting...' : 'Reset' }}
                    </span>
                </Button> -->

                <!-- <Button class="flex items-center gap-2 text-white transition-colors" :class="tourForm.hasChanges
                    ? 'bg-yellow-600 hover:bg-yellow-700'
                    : 'bg-muted text-muted-foreground'
                    " :disabled="isReseting ||
                        isSaving ||
                        isChangingStatus ||
                        !tourForm.hasChanges
                        " @click="saveTourChanges">
                    <Icon v-if="isSaving" icon="lucide:loader-2" class="size-4 animate-spin" />

                    <Icon v-else icon="lucide:save" class="size-4" />

                    <span>
                        {{ isSaving ? 'Saving...' : 'Save Changes' }}
                    </span>
                </Button> -->

                <!-- <PublishStatusDropdown v-model:state="tourForm.form.overviewItems.state"
                    v-model:visibility="tourForm.form.overviewItems.visibility" :loading="isChangingStatus"
                    @change="updateStatus" /> -->

            </FormHeader>

            <FormBody>
                <FormNav>
                    <NavButton :loading="false" :label="TOUR_SECTION.OVERVIEW" :active="isActive(TOUR_SECTION.OVERVIEW)"
                        @click="setSection(TOUR_SECTION.OVERVIEW)" />
                    <NavButton :label="TOUR_SECTION.ITINERARIES" :active="isActive(TOUR_SECTION.ITINERARIES)"
                        @click="setSection(TOUR_SECTION.ITINERARIES)" />
                    <NavButton :label="TOUR_SECTION.ROUTES" :active="isActive(TOUR_SECTION.ROUTES)"
                        @click="setSection(TOUR_SECTION.ROUTES)" />
                    <NavButton :label="TOUR_SECTION.HOTELS" :active="isActive(TOUR_SECTION.HOTELS)"
                        @click="setSection(TOUR_SECTION.HOTELS)" />
                    <NavButton :label="TOUR_SECTION.PRICE_AND_SCHEDULE"
                        :active="isActive(TOUR_SECTION.PRICE_AND_SCHEDULE)"
                        @click="setSection(TOUR_SECTION.PRICE_AND_SCHEDULE)" />
                    <NavButton :label="TOUR_SECTION.ASSETS_AND_IMAGES"
                        :active="isActive(TOUR_SECTION.ASSETS_AND_IMAGES)"
                        @click="setSection(TOUR_SECTION.ASSETS_AND_IMAGES)" />
                </FormNav>
                <FormField>
                    <OverviewSection v-if="isActive(TOUR_SECTION.OVERVIEW)" />
                </FormField>
            </FormBody>
        </FormMain>
        <ScrollToTopButton />
    </AppLayout>
</template>