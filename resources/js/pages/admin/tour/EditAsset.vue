<script setup lang="ts">
import { ref } from 'vue'
import { Head } from '@inertiajs/vue3'

import {
    ImagePlus,
    Video,
    Upload,
    Trash2,
    RotateCcw,
    GripVertical,
} from '@lucide/vue'

import AppLayout from '@/layouts/AppLayout.vue'
import type { BreadcrumbItem } from '@/types'



import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from '@/components/ui/card'

import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import ScrollToTopButton from '@/components/ScrollToTopButton.vue'
import SaveButton from '@/components/form/tour/button/SaveButton.vue'
import FormHeader from '@/components/form/tour/FormHeader.vue'
import FormMain from '@/components/form/tour/FormMain.vue'
import NavButton from '@/components/form/tour/button/NavButton.vue'
import FormNav from '@/components/form/tour/FormNav.vue'
import FormField from '@/components/form/tour/FormField.vue'
import AppImage from '@/components/AppImage.vue'
import GallerySection from '@/components/edit-tour-assets/GallerySection.vue'
import FormBody from '@/components/form/tour/FormBody.vue'

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Tours', href: '/admin/tours' },
    { title: 'Assets', href: '#' },
]

const ASSET_SECTION = {
    GALLERY: 'gallery',
    VIDEO: 'video',
} as const

const activeSection = ref(ASSET_SECTION.GALLERY)

const isActive = (section: string) => activeSection.value === section

const setSection = (section: string) => {
    activeSection.value = section
}


</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">

        <Head title="Tour Assets" />

        <FormMain>
            <FormHeader>
                <SaveButton disabled />
            </FormHeader>

            <FormBody>
                <FormNav class="p-2">
                    <NavButton label="Image Gallery" :active="isActive(ASSET_SECTION.GALLERY)" :loading="false"
                        :error="false" @click="setSection(ASSET_SECTION.GALLERY)" />

                    <NavButton label="Promotional Video" :active="isActive(ASSET_SECTION.VIDEO)" :loading="false"
                        :error="false" @click="setSection(ASSET_SECTION.VIDEO)" />
                </FormNav>

                <FormField>

                    <GallerySection v-if="isActive(ASSET_SECTION.GALLERY)" :gallery="[]" />

                    <!-- PROMOTIONAL VIDEO -->
                    <div v-if="isActive(ASSET_SECTION.VIDEO)">
                        <Card class="overflow-hidden">
                            <CardHeader class="border-b">
                                <CardTitle class="flex items-center gap-3 text-base">
                                    <span
                                        class="flex size-10 items-center justify-center rounded-lg bg-rose-100 text-rose-700 dark:bg-rose-950/50 dark:text-rose-400">
                                        <Video class="size-5" />
                                    </span>

                                    <div>
                                        <p>Promotional Video</p>
                                        <p class="text-xs font-normal text-muted-foreground">
                                            Manage your tour promotional video.
                                        </p>
                                    </div>
                                </CardTitle>
                            </CardHeader>

                            <CardContent class="space-y-5 p-4 md:p-6">
                                <!-- VIDEO PREVIEW -->
                                <div class="overflow-hidden rounded-xl border">
                                    <div
                                        class="relative flex aspect-video max-h-96 items-center justify-center bg-black">
                                        <div class="flex flex-col items-center gap-3 text-white/70">
                                            <Video class="size-12" />
                                            <p class="text-sm font-medium">
                                                Promotional Video Preview
                                            </p>
                                            <p class="text-xs text-white/50">
                                                Video preview placeholder
                                            </p>
                                        </div>
                                    </div>

                                    <div class="space-y-3 p-3">
                                        <Input model-value="Tokyo Travel Promotional Video" placeholder="Video name" />

                                        <div class="flex items-center justify-between">
                                            <p class="text-xs text-muted-foreground">
                                                24.5 MB
                                            </p>

                                            <Button type="button" variant="ghost" size="sm" class="text-destructive">
                                                <Trash2 class="mr-2 size-4" />
                                                Remove
                                            </Button>
                                        </div>
                                    </div>
                                </div>

                                <!-- VIDEO INFORMATION -->
                                <div class="space-y-1">
                                    <p class="text-xs text-muted-foreground">
                                        Only one promotional video is allowed per tour.
                                    </p>

                                    <p class="text-xs text-muted-foreground">
                                        Maximum video duration: 1 minute (60 seconds).
                                    </p>

                                    <p class="text-xs text-muted-foreground">
                                        Supported formats: MP4, MOV and WebM.
                                    </p>
                                </div>
                            </CardContent>
                        </Card>
                    </div>
                </FormField>
            </FormBody>
        </FormMain>

        <ScrollToTopButton />
    </AppLayout>
</template>
