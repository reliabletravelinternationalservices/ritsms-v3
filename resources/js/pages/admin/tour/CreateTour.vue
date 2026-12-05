<script setup lang="ts">
import { provide, ref } from 'vue'
import CreateButton from '@/components/form/tour/button/CreateButton.vue'
import NavButton from '@/components/form/tour/button/NavButton.vue'
import FormBody from '@/components/form/tour/FormBody.vue'
import FormHeader from '@/components/form/tour/FormHeader.vue'
import FormMain from '@/components/form/tour/FormMain.vue'
import FormNav from '@/components/form/tour/FormNav.vue'
import ScrollToTopButton from '@/components/ScrollToTopButton.vue'
import AppLayout from '@/layouts/AppLayout.vue'
import { tourService } from '@/services/tourService'
import type { BreadcrumbItem } from '@/types'
import { Head, useForm } from '@inertiajs/vue3'
import { toast } from 'vue-sonner'
import { Overview } from '@/types/form/tour'
import OverviewSection from '@/components/form/tour/section/OverviewSection.vue'
import FormField from '@/components/form/tour/FormField.vue'
import { OverviewFormKey } from '@/stores/tour/useOverviewStore'

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Tour Management',
        href: route('admin.tours'),
    },
    {
        title: 'Create',
        href: route('admin.tours.create.index'),
    },
]



const isSaving = ref(false)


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
    category: '',
    duration: '',
    itinerary_type: '',
    booking_deadline: '',
})

provide(OverviewFormKey, form)


import axios from 'axios'
import { router } from '@inertiajs/vue3'

async function createDraftTour() {
    if (isSaving.value || !form.isDirty) return

    isSaving.value = true
    form.clearErrors()

    try {
        const response = await tourService.createTourOverview(form.data())

        const tourId = response.data.id

        toast.success('Tour draft created successfully.')

        router.visit(route('admin.tours.edit.index', {
            tour: tourId,
        }))

    } catch (error: unknown) {
        if (axios.isAxiosError(error) && error.response?.status === 422) {
            const errors = error.response.data.errors as Record<string, string[]>

            Object.entries(errors).forEach(([field, messages]) => {
                form.setError(field as keyof Overview, messages[0])
            })

            toast.error('Please check the form for errors.')
        } else {
            console.error(error)
            toast.error('Failed to create tour draft.')
        }
    } finally {
        isSaving.value = false
    }
}

</script>

<template>

    <Head title="Create Tour" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <FormMain>
            <FormHeader>
                <CreateButton :disabled="!form.isDirty" :loading="isSaving" @create="createDraftTour" />
            </FormHeader>

            <FormBody>
                <FormNav>
                    <NavButton label="Overview" :active="true" :loading="isSaving"
                        :error="Object.keys(form.errors).length > 0" />
                </FormNav>
                <FormField>
                    <OverviewSection :loading="isSaving" />
                </FormField>
            </FormBody>
        </FormMain>

        <ScrollToTopButton />
    </AppLayout>
</template>
