<script setup lang="ts">
import { computed, provide, ref } from 'vue'
import NavButton from '@/components/form/tour/button/NavButton.vue'
import FormBody from '@/components/form/tour/FormBody.vue'
import FormHeader from '@/components/form/tour/FormHeader.vue'
import FormMain from '@/components/form/tour/FormMain.vue'
import FormNav from '@/components/form/tour/FormNav.vue'
import ScrollToTopButton from '@/components/ScrollToTopButton.vue'
import AppLayout from '@/layouts/AppLayout.vue'
import type { BreadcrumbItem } from '@/types'
import { Head } from '@inertiajs/vue3'
import FormField from '@/components/form/tour/FormField.vue'
import { TourFormKey } from '@/provider/form/tour/tour-form-provider'
import { useTourForm } from '@/composables/tour/useTourForm'
import OverviewSection from '@/components/form/tour/overview/OverviewSection.vue'
import { TOUR_SECTION, TourSection, TourSectionState } from '@/provider/form/tour/tour-form-section-provider'
import InclusionAndExclusionSection from '@/components/form/tour/overview/InclusionAndExclusionSection.vue'
import PolicySection from '@/components/form/tour/overview/PolicySection.vue'
import ThumbnailSection from '@/components/form/tour/overview/ThumbnailSection.vue'
import PreviewButton from '@/components/form/tour/button/PreviewButton.vue'
import TourPreviewModal from '@/components/form/tour/overview/TourPreviewModal.vue'
import { TourFormData } from '@/types/tour'
import SaveButton from '@/components/form/tour/button/SaveButton.vue'



interface Props {
    tour: TourFormData
}


const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Tour Management',
        href: route('admin.tours.index'),
    },
    {
        title: 'Edit',
        href: route('admin.tours.edit.index', { tour: props.tour.id }),
    },
]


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


const {
    form,
    fill,
    editTour,
    isPreview,
    openPreview,
} = useTourForm()


fill(props.tour)

provide(TourFormKey, {
    form
})

const isSaving = computed(() => form.processing)

</script>


<template>

    <Head title="Edit Tour" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <FormMain>
            <FormHeader>
                <PreviewButton :disabled="isSaving" @preview="openPreview" />
                <SaveButton :disabled="!form.isDirty" :loading="isSaving" @create="editTour(tour.id)" />
            </FormHeader>

            <FormBody>
                <FormNav>
                    <NavButton label="Overview" :active="isActive(TOUR_SECTION.OVERVIEW)" :loading="isSaving"
                        :error="Object.keys(form.errors).length > 0" @click="setSection(TOUR_SECTION.OVERVIEW)" />
                    <NavButton label="Inclusion and Exclusion"
                        :active="isActive(TOUR_SECTION.INCLUSIONS_AND_EXCLUSIONS)" :loading="isSaving"
                        :error="Object.keys(form.errors).length > 0"
                        @click="setSection(TOUR_SECTION.INCLUSIONS_AND_EXCLUSIONS)" />
                    <NavButton label="Policies" :active="isActive(TOUR_SECTION.POLICIES)" :loading="isSaving"
                        :error="Object.keys(form.errors).length > 0" @click="setSection(TOUR_SECTION.POLICIES)" />
                    <NavButton label="Thumbnail" :active="isActive(TOUR_SECTION.THUMBNAIL)" :loading="isSaving"
                        :error="Object.keys(form.errors).length > 0" @click="setSection(TOUR_SECTION.THUMBNAIL)" />
                </FormNav>
                <FormField>
                    <OverviewSection v-if="isActive(TOUR_SECTION.OVERVIEW)" :loading="isSaving" />
                    <InclusionAndExclusionSection v-if="isActive(TOUR_SECTION.INCLUSIONS_AND_EXCLUSIONS)"
                        :loading="isSaving" />

                    <PolicySection v-if="isActive(TOUR_SECTION.POLICIES)" :loading="isSaving" />
                    <ThumbnailSection v-if="isActive(TOUR_SECTION.THUMBNAIL)" :loading="isSaving" />
                </FormField>
            </FormBody>
        </FormMain>

        <ScrollToTopButton />
        <TourPreviewModal v-model:open="isPreview" />
    </AppLayout>
</template>