<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

interface Props {
    title: string;
    description: string;
    image?: string;
    url?: string;
    type?: string;
    robots?: string;
    schema?: Record<string, any> | Record<string, any>[];
}

const props = withDefaults(defineProps<Props>(), {
    image: '/storage/upload/agency/logo.png',
    type: 'website',
    robots: 'index,follow,max-image-preview:large',
});

const siteName = 'Reliable International Travel Services';

const fullTitle = `${props.title} | ${siteName}`;
</script>

<template>

    <Head :title="fullTitle">
        <meta head-key="description" name="description" :content="description" />
        <meta head-key="robots" name="robots" :content="robots" />

        <link v-if="url" head-key="canonical" rel="canonical" :href="url" />

        <!-- Open Graph -->
        <meta head-key="og:title" property="og:title" :content="fullTitle" />
        <meta head-key="og:description" property="og:description" :content="description" />
        <meta head-key="og:image" property="og:image" :content="image" />
        <meta v-if="url" head-key="og:url" property="og:url" :content="url" />
        <meta head-key="og:type" property="og:type" :content="type" />
        <meta head-key="og:site_name" property="og:site_name" :content="siteName" />

        <!-- Twitter -->
        <meta head-key="twitter:card" name="twitter:card" content="summary_large_image" />
        <meta head-key="twitter:title" name="twitter:title" :content="fullTitle" />
        <meta head-key="twitter:description" name="twitter:description" :content="description" />
        <meta head-key="twitter:image" name="twitter:image" :content="image" />

        <!-- Structured Data -->
        <component v-if="schema" :is="'script'" head-key="structured-data" type="application/ld+json">{{
            JSON.stringify(schema) }}</component>
    </Head>
</template>
