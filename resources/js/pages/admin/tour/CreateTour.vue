<script setup lang="ts">
import { provide } from 'vue'
import CreateButton from '@/components/form/tour/button/CreateButton.vue'
import NavButton from '@/components/form/tour/button/NavButton.vue'
import FormBody from '@/components/form/tour/FormBody.vue'
import FormHeader from '@/components/form/tour/FormHeader.vue'
import FormMain from '@/components/form/tour/FormMain.vue'
import FormNav from '@/components/form/tour/FormNav.vue'
import ScrollToTopButton from '@/components/ScrollToTopButton.vue'
import AppLayout from '@/layouts/AppLayout.vue'
import type { BreadcrumbItem } from '@/types'
import { Head } from '@inertiajs/vue3'
import OverviewSection from '@/components/form/tour/section/OverviewSection.vue'
import FormField from '@/components/form/tour/FormField.vue'
import { TourFormKey } from '@/provider/form/tour/tour-form-provider'
import { useTourForm } from '@/composables/tour/useTourForm'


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


const {
    form,
    validationErrors,
    isSaving,
    setValidationErrors,
    getValidationError,
    clearValidationErrors,
    createDraftTour,
} = useTourForm()


provide(TourFormKey, {
    form,
    validationErrors,
    setValidationErrors,
    getValidationError,
    clearValidationErrors,
})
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
