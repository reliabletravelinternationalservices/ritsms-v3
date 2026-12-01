
<script setup lang="ts">
import ImageViewer from '@/components/ImageViewer.vue';
import { ref } from 'vue';
import { ImageProps } from '../../home/types';


interface Props{
    clientImages: Record<string, ImageProps[]>;
}

defineProps<Props>();


const imageViewer = ref<InstanceType<typeof ImageViewer> | null>(null)




</script>

<template>
    <section
        class="w-full py-12 md:py-16"
        aria-labelledby="client-highlights-heading"
    >
        <!-- Section Heading -->
        <header class="text-center max-w-3xl mx-auto px-4">
            <h2
                id="client-highlights-heading"
                class="text-2xl md:text-3xl font-bold text-[var(--tertiary-custom)]"
            >
                Travel Memories Through the Years
            </h2>

            <p class="mt-3 text-sm md:text-base text-[var(--muted-custom)]">
                Explore memorable journeys and unforgettable experiences
                shared by our clients throughout the years. From exciting
                destinations to meaningful travel moments, discover the
                adventures we've been privileged to be part of.
            </p>
        </header>

        <!-- Client Travel Highlights -->
        <div
            class="w-full max-w-5xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6 px-4 mt-8"
        >
            <article
                class="group relative w-full overflow-hidden rounded-xl aspect-video bg-gray-100"
                @click="imageViewer?.open(0)"
            >
                <!-- Destination / Travel Image -->
                <img
                    v-if="clientImages['2009_2025'] && clientImages['2009_2025'].length > 0"
                    :src="clientImages['2009_2025'][0].src"
                    :alt="clientImages['2009_2025'][0].alt"
                    class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
                    loading="lazy"
                    decoding="async"
                />

                <!-- Image Overlay -->
                <div
                    class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent"
                ></div>

                <!-- Year Label -->
                <div class="absolute bottom-0 left-0 w-full p-4 md:p-5">
                    <p class="text-xs uppercase tracking-[0.2em] text-white/80 font-medium">
                        Client Travel Highlights
                    </p>

                    <h3 class="text-2xl md:text-3xl font-bold text-white mt-1">
                        2009-2025
                    </h3>
                </div>
            </article>
        </div>
    </section>

    <ImageViewer
        ref="imageViewer"
        :images="clientImages['2009_2025'] || []"
        :show-index="true"
    />
</template>
