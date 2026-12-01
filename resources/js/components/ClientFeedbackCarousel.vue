

<script setup lang="ts">
import { ref } from 'vue'

import 'vue3-carousel/carousel.css'
import { Carousel, Slide, Navigation } from 'vue3-carousel'
import { Icon } from '@iconify/vue'

import ImageViewer from '@/components/ImageViewer.vue'

import type { ImageProps } from '@/pages/client/home/types'

interface Props {
    feedbacks: ImageProps[]
}

defineProps<Props>()

const imageViewer = ref<InstanceType<typeof ImageViewer> | null>(null)

// ==========================================
// CAROUSEL CONFIG
// ==========================================

const carouselConfig = {
    itemsToShow: 1,
    itemsToScroll: 1,
    gap: 10,
    clamp: true,
    mouseDrag: true,

    breakpoints: {
        768: {
            itemsToShow: 2,
            itemsToScroll: 1,
            gap: 10,
        },
        1024: {
            itemsToShow: 3.1,
            itemsToScroll: 2,
            gap: 15,
            mouseDrag: false,
        },
    },
}
</script>


<template>
    <!-- CLIENT FEEDBACK CAROUSEL -->
    <Carousel v-bind="carouselConfig" class="w-full">
        <Slide
            v-for="(feedback, index) in feedbacks"
            :key="feedback.id"
        >
            <div
                class="carousel__item relative flex h-[280px] w-full cursor-zoom-in items-center justify-center overflow-hidden rounded-lg bg-muted md:h-[400px]"
                @click="imageViewer?.open(index)"
            >
                <img
                    :src="feedback.src"
                    :alt="feedback.alt"
                    loading="lazy"
                    class="h-full w-full object-contain"
                />

                <div class="absolute bottom-3 right-3 rounded-full bg-black/60 p-2 text-white">
                    <Icon
                        icon="material-symbols:zoom-in"
                        width="22"
                        height="22"
                    />
                </div>
            </div>
        </Slide>

        <template #addons>
            <Navigation class="hidden md:block">
                <template #prev>
                    <div class="flex h-[400px] w-full items-center justify-center bg-black/10 transition hover:bg-black/30">
                        <Icon
                            icon="material-symbols:keyboard-arrow-left"
                            width="24"
                            height="24"
                            class="text-white"
                        />
                    </div>
                </template>

                <template #next>
                    <div class="flex h-[400px] w-full items-center justify-center bg-black/10 transition hover:bg-black/30">
                        <Icon
                            icon="material-symbols:keyboard-arrow-right"
                            width="24"
                            height="24"
                            class="text-white"
                        />
                    </div>
                </template>
            </Navigation>
        </template>
    </Carousel>

    <!-- REUSABLE FULLSCREEN VIEWER -->
    <ImageViewer
        ref="imageViewer"
        :images="feedbacks"
    />
</template>

<style scoped>
:deep(.carousel__viewport) {
    height: 100%;
}

:deep(.carousel__slide) {
    padding: 5px;
}

:deep(.carousel__prev),
:deep(.carousel__next) {
    margin: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 40px;
}

:deep(.carousel__prev:disabled),
:deep(.carousel__next:disabled) {
    opacity: 0.3;
    cursor: not-allowed;
}
</style>

<style scoped>
:deep(.carousel__viewport) {
    height: 100%;
}

:deep(.carousel__slide) {
    padding: 5px;
}

:deep(.carousel__prev),
:deep(.carousel__next) {
    margin: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 40px;
}

:deep(.carousel__prev:disabled),
:deep(.carousel__next:disabled) {
    opacity: 0.3;
    cursor: not-allowed;
}
</style>
