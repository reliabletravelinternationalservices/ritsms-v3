<script setup lang="ts">
// layouts
import AppLayout from '@/layouts/ClientAppLayout.vue';

// COMPONENTS
import TitleHeader from './section/TitleHeader.vue';
import DestinationList from './section/DestinationList.vue';


</script>


<template>
    <AppLayout>
        <TitleHeader title="Countries And Destinations" description="We included all the countries that included in our services and currently expanding for more tourist destinations" />
        <DestinationList />
    </AppLayout>     
</template>
