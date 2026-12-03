<script setup lang="ts">
// LAYOUT
import AppLayout from '@/layouts/ClientAppLayout.vue';

// COMPONENTS
import MotionWrapper from '@/components/ui/MotionWrapper.vue';
import CarouselSection from '@/pages/client/home/section/ImageCarousel.vue';

// SECTIONS
import DestinationCarousel from './section/DestinationCarousel.vue';
import InboundPackageCarousel from './section/InboundPackageCarousel.vue';
import OutboundPackageCarousel from './section/OutboundPackageCarousel.vue';
import AgencyServices from './section/AgencyServices.vue';
import AboutAgency from './section/AboutAgency.vue';
import PartnerAgency from './section/PartnerAgency.vue';
import InquiryForm from './section/InquiryForm.vue';
import ClientFeedback from './section/ClientFeedback.vue';

//CONSTANTS
import {
    LANDING_DELAYS,
} from './constants';
import SEOHead from '@/components/head/SEOHead.vue';


const seoSchema = {
    '@context': 'https://schema.org',
    '@type': 'TravelAgency',
    name: 'Reliable International Travel Services',
    url: 'https://reliabletravelph.com',
    image: 'https://reliabletravelph.com/storage/upload/agency/logo.png',
    areaServed: 'Philippines',
    priceRange: '$$',
    sameAs: [
        'https://www.facebook.com/reliableinternationaltravelservices',
        'https://www.instagram.com/reliabletravelph/',
        'https://www.tiktok.com/@reliabletravelph',
        'https://www.youtube.com/@reliabletravelservices',
    ],
};

</script>

<template>
    <SEOHead title="Discover the world with us"
        description="Reliable International Travel Services is a trusted travel agency in the Philippines, offering inbound and outbound travel packages, destination tours, and exceptional customer service."
        :schema="seoSchema" />
    <AppLayout>
        <CarouselSection />

        <MotionWrapper :delay="LANDING_DELAYS.destinationSection">
            <DestinationCarousel />
        </MotionWrapper>

        <MotionWrapper :delay="LANDING_DELAYS.inboundSection">
            <InboundPackageCarousel />
        </MotionWrapper>

        <MotionWrapper :delay="LANDING_DELAYS.outboundSection">
            <OutboundPackageCarousel />
        </MotionWrapper>

        <MotionWrapper :delay="LANDING_DELAYS.servicesSection">
            <AgencyServices />
        </MotionWrapper>

        <MotionWrapper :delay="LANDING_DELAYS.aboutSection">
            <AboutAgency />
        </MotionWrapper>

        <MotionWrapper :delay="LANDING_DELAYS.partnerSection">
            <PartnerAgency />
        </MotionWrapper>

        <MotionWrapper :delay="LANDING_DELAYS.inquirySection">
            <InquiryForm />
        </MotionWrapper>

        <MotionWrapper :delay="LANDING_DELAYS.feedbackSection">
            <ClientFeedback />
        </MotionWrapper>
    </AppLayout>
</template>
