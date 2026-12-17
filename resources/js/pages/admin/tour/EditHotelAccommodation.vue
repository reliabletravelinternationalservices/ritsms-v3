<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3'
import { ref } from 'vue'

import AppLayout from '@/layouts/AppLayout.vue'
import type { BreadcrumbItem } from '@/types'

import {
    Loader2,
} from '@lucide/vue'

import { Button } from '@/components/ui/button'

import FormMain from '@/components/form/tour/FormMain.vue'
import FormHeader from '@/components/form/tour/FormHeader.vue'
import FormBody from '@/components/form/tour/FormBody.vue'
import FormField from '@/components/form/tour/FormField.vue'

import ScrollToTopButton from '@/components/ScrollToTopButton.vue'
import { truncateText } from '@/lib/utils'
import HotelInformationSection from '@/components/edit-hotel-accommodation/HotelInformationSection.vue'
import HotelGallerySection from '@/components/edit-hotel-accommodation/HotelGallerySection.vue'
import { useEditHotelGallery } from '@/composables/tour/tour-hotel-accommodation/useEditHotelGallery'
import { Hotel } from '@/types/hotel'
import { toast } from 'vue-sonner'
import { AssetType, ImageData } from '@/types/media'

// --------------------------------------------------
// Breadcrumbs
// --------------------------------------------------

interface Props {
    tour: {
        id: number
        name: string
    },
    hotel: Hotel | null
}


const props = defineProps<Props>()


const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Tour Management',
        href: route('admin.tours.index'),
    },
    {
        title: truncateText(props.tour.name),
        href: route('admin.tours.view.index', { tour: props.tour.id }),
    },
    {
        title: 'Manage Hotels',
        href: '',
    },
]


const {
    images,
    removedImagesIds,
    addImages,
    removeImage,
    updateSortOrder,
} = useEditHotelGallery(props.hotel?.gallery)

const contents = ref<string | undefined>(props.hotel?.body)

const loading = ref(false)




type RequestFile = {
    assetId: number | null
    name: string
    file: File | null
    type: AssetType
    sort_order: number
}

function processFile(file: ImageData): RequestFile {
    return {
        assetId: file.assetId,
        name: file.name,
        file: file.file ?? null,
        type: file.type,
        sort_order: file.sort_order
    }
}

type FormData = {
    body: string | null,
    images: RequestFile[] | null
    removeAssetIds: number[]
}

function saveChanges() {
    const data: FormData = {
        body: contents.value ?? null,
        images: images.value?.length
            ? images.value.map(processFile)
            : null,
        removeAssetIds: [
            ...removedImagesIds.value,
        ],
    }

    router.post(
        route('admin.tours.hotels.edit.update', { tour: props.tour.id }),
        data,
        {
            forceFormData: true,
            preserveScroll: true,

            onStart: () => {
                loading.value = true
            },

            onSuccess: () => {
                toast.success('Hotel Accommodation updated successfully')
            },

            onError: (errors) => {
                console.error(errors)
                toast.error("Failed to update")
            },

            onFinish: () => {
                loading.value = false
            },
        },
    )
}

</script>

<template>

    <Head title="Manage Hotels" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <FormMain>

            <!-- Header -->
            <FormHeader>
                <div class="ml-auto flex items-center gap-2">
                    <Button type="button" size="sm" :disabled="loading" @click="saveChanges">
                        <Loader2 v-if="loading" class="size-4 animate-spin" />

                        {{ loading ? 'Saving...' : 'Save Changes' }}
                    </Button>
                </div>
            </FormHeader>

            <!-- Body -->
            <FormBody>
                <FormField class="mt-0">
                    <div class="w-full space-y-6">

                        <!-- ================================= -->
                        <!-- HOTEL INFORMATION -->
                        <!-- ================================= -->

                        <HotelInformationSection v-model="contents" />

                        <div class="border-t" />

                        <!-- ================================= -->
                        <!-- HOTEL GALLERY -->
                        <!-- ================================= -->

                        <HotelGallerySection v-model="images" @add="addImages" @remove="removeImage"
                            @sort="updateSortOrder" />

                    </div>
                </FormField>
            </FormBody>
        </FormMain>

        <ScrollToTopButton />
    </AppLayout>
</template>
