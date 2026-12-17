<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3'

import AppLayout from '@/layouts/AppLayout.vue'
import type { BreadcrumbItem } from '@/types'
import ScrollToTopButton from '@/components/ScrollToTopButton.vue'
import SaveButton from '@/components/form/tour/button/SaveButton.vue'
import FormHeader from '@/components/form/tour/FormHeader.vue'
import FormMain from '@/components/form/tour/FormMain.vue'
import NavButton from '@/components/form/tour/button/NavButton.vue'
import FormNav from '@/components/form/tour/FormNav.vue'
import FormField from '@/components/form/tour/FormField.vue'
import GallerySection from '@/components/edit-tour-assets/GallerySection.vue'
import FormBody from '@/components/form/tour/FormBody.vue'
import { truncateText } from '@/lib/utils'
import { AssetType, ImageData, MediaAsset } from '@/types/media'
import { useEditGalleryAsset } from '@/composables/tour/tour-assets/useEditGalleryAsset'
import { AssetSection, useEditAssetSection } from '@/composables/tour/tour-assets/useEditAssetSection'
import VideoSection from '@/components/edit-tour-assets/VideoSection.vue'
import { useEditVideoAsset } from '@/composables/tour/tour-assets/useEditVideoAsset'
import { computed, ref } from 'vue'
import { toast } from 'vue-sonner'

interface Props {
    tour: {
        id: number,
        name: string
    },
    galleryAsset: MediaAsset[] | null
    videoAsset: MediaAsset | null
}

const props = defineProps<Props>()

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
    {
        title: 'Manage Asset',
        href: route('admin.tours.assets.edit.index', {
            tour: props.tour.id,
        }),
    },
]


const {
    isActive,
    setSection,
} = useEditAssetSection()

const {
    images,
    isDirtyImages,
    removedImagesIds,
    addImages,
    removeImage,
    updateSortOrder,
} = useEditGalleryAsset(props.galleryAsset)

const {
    video,
    isDirtyVideo,
    removedVideoId,
    addFile,
    removeFile,
} = useEditVideoAsset(props.videoAsset)


function processFile(file: ImageData): RequestFile {
    return {
        assetId: file.assetId,
        name: file.name,
        file: file.file ?? null,
        type: file.type,
        sort_order: file.sort_order
    }
}

const isDirty = computed(() => isDirtyImages && isDirtyVideo)



type RequestFile = {
    assetId: number | null
    name: string
    file: File | null
    type: AssetType
    sort_order: number
}

type FormData = {
    images: RequestFile[] | null
    video: RequestFile | null
    removeAssetIds: number[]
}

const loading = ref(false)

function saveAssetChanges() {
    const data: FormData = {
        images: images.value?.length
            ? images.value.map(processFile)
            : null,

        video: video.value
            ? processFile(video.value)
            : null,

        removeAssetIds: [
            ...removedImagesIds.value,
            ...(removedVideoId.value ? [removedVideoId.value] : []),
        ],
    }

    router.post(
        route('admin.tours.assets.edit.update', {
            tour: props.tour.id,
        }),
        data,
        {
            forceFormData: true,
            preserveScroll: true,

            onStart: () => {
                loading.value = true
            },

            onSuccess: () => {
                toast.success('Asset updated successfully')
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
    <AppLayout :breadcrumbs="breadcrumbs">

        <Head title="Tour Assets" />

        <FormMain>
            <FormHeader>
                <SaveButton :disabled="!isDirty || loading" @create="saveAssetChanges" />
            </FormHeader>

            <FormBody>
                <FormNav class="p-2">
                    <NavButton label="Image Gallery" :active="isActive(AssetSection.GALLERY)" :loading="loading"
                        @click="setSection(AssetSection.GALLERY)" />

                    <NavButton label="Promotional Video" :active="isActive(AssetSection.VIDEO)" :loading="loading"
                        @click="setSection(AssetSection.VIDEO)" />
                </FormNav>

                <FormField>

                    <GallerySection v-if="isActive(AssetSection.GALLERY)" v-model="images" @add="addImages"
                        @remove="removeImage" @sort="updateSortOrder" />

                    <VideoSection v-if="isActive(AssetSection.VIDEO)" v-model="video" @add="addFile"
                        @remove="removeFile" @update="video && (video.name = $event)" />

                </FormField>
            </FormBody>
        </FormMain>

        <ScrollToTopButton />
    </AppLayout>
</template>
