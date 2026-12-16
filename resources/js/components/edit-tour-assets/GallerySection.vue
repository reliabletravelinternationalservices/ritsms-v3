<script setup lang="ts">
import { ImagePlus } from '@lucide/vue';
import { Card, CardContent, CardHeader, CardTitle } from '../ui/card';
import { MediaAsset } from '@/types/media';
import UploadImagesButton from './button/UploadImagesButton.vue';
import ImageCard from './card/ImageCard.vue';
import { useEditGalleryAsset } from '@/composables/tour/tour-assets/useEditGalleryAsset';
import EmptyImagePlaceholder from './placeholder/EmptyImagePlaceholder.vue';
import CardFooter from './card/CardFooter.vue';
import { computed } from 'vue';
import { VueDraggable } from 'vue-draggable-plus';

interface Props {
    gallery: MediaAsset[] | null
}

const props = defineProps<Props>()


const MAX_IMAGES = 10


const {
    images,
    addImages,
    removeImage,
    updateSortOrder,

} = useEditGalleryAsset(props.gallery)



const remainingUpload = computed(() => MAX_IMAGES - images.length)


</script>

<template>
    <div>
        <Card class="overflow-hidden">
            <!-- HEADER -->
            <CardHeader class="flex flex-row items-center justify-between border-b px-4 py-3">
                <CardTitle class="flex items-center gap-2 text-sm">
                    <ImagePlus class="size-4 text-muted-foreground" />
                    Image Gallery
                </CardTitle>

                <span class="text-xs tabular-nums text-muted-foreground">
                    {{ gallery?.length ?? 0 }} / {{ MAX_IMAGES }}
                </span>
            </CardHeader>

            <CardContent class="space-y-4 p-4">
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                    <VueDraggable v-model="images" :animation="200" ghost-class="opacity-40" handle=".drag-handle"
                        class="contents" @end="updateSortOrder">
                        <div v-for="(item, index) in images" :key="item.key" class="min-w-0">
                            <ImageCard :image="item" :index="index" @remove="removeImage" />
                        </div>
                    </VueDraggable>

                    <UploadImagesButton v-if="remainingUpload > 0" :remaining-upload="remainingUpload"
                        @upload="addImages" />
                </div>

                <EmptyImagePlaceholder v-if="images.length === 0" />

                <CardFooter :max-upload="MAX_IMAGES" />
            </CardContent>
        </Card>
    </div>
</template>