
<script setup lang="ts">
import { ImageItem, imageViewer } from '@/lib/imageViewer';
import { CLIENT_IMAGES } from '@/pages/client/home/constants'

// Adjust these image paths to match your actual image assets.
const clientHighlights = [
    {
        year: '2009-2025',
        image: CLIENT_IMAGES[0]?.src,
        alt: 'Reliable International Travel Services client travel highlights for 2026',
    },
]


const images = CLIENT_IMAGES.map((image) => ({
    url: image.src,
    alt_text: image.alt,
} as ImageItem));

const openImageViewer = () => {
    imageViewer.open(images);
}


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
                v-for="highlight in clientHighlights"
                :key="highlight.year"
                class="group relative w-full overflow-hidden rounded-xl aspect-video bg-gray-100"
                @click="openImageViewer"
            >
                <!-- Destination / Travel Image -->
                <img
                    v-if="highlight.image"
                    :src="highlight.image"
                    :alt="highlight.alt"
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
                        {{ highlight.year }}
                    </h3>
                </div>
            </article>
        </div>
    </section>
</template>
