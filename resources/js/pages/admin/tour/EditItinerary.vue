<script setup lang="ts">
import { Head } from '@inertiajs/vue3'

import AppLayout from '@/layouts/AppLayout.vue'
import type { BreadcrumbItem } from '@/types'

import {
    ListOrdered,
    Plus,
    Loader2,
} from '@lucide/vue'

import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import TextArea from '@/components/tiptap/TextArea.vue'

import { truncateText } from '@/lib/utils'

import { useEditItinerary } from '@/composables/tour/tour-itinerary/useEditItinerary'

import FormMain from '@/components/form/tour/FormMain.vue'
import FormHeader from '@/components/form/tour/FormHeader.vue'
import FormBody from '@/components/form/tour/FormBody.vue'
import FormField from '@/components/form/tour/FormField.vue'
import FormNav from '@/components/form/tour/FormNav.vue'
import Label from '@/components/form/Label.vue'

import EmptyItinerary from '@/components/edit-tour-itinerary/EmptyItinerary.vue'
import ItemAction from '@/components/edit-tour-itinerary/ItemAction.vue'

// --------------------------------------------------
// Props
// --------------------------------------------------

interface Props {
    tourId: number
    tourName: string
    itinerary: {
        id?: number
        day_no: number
        title: string
        activities: string | null
    }[]
}

const props = defineProps<Props>()

// --------------------------------------------------
// Breadcrumbs
// --------------------------------------------------

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Tour Management',
        href: route('admin.tours.index'),
    },
    {
        title: truncateText(props.tourName),
        href: route('admin.tours.view.index', {
            tour: props.tourId,
        }),
    },
    {
        title: 'Manage Itinerary',
        href: '',
    },
]

// --------------------------------------------------
// Itinerary
// --------------------------------------------------

const {
    form,
    isSaving,
    dayCount,
    hasInvalidTitles,
    canSave,
    addDay,
    removeDay,
    moveDay,
    saveItinerary,
} = useEditItinerary(props.tourId, props.itinerary)

// --------------------------------------------------
// Navigation
// --------------------------------------------------

// function goBack() {
//     router.visit(
//         route('admin.tours.view.index', {
//             tour: props.tourId,
//         })
//     )
// }
</script>

<template>

    <Head title="Manage Itinerary" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <FormMain>
            <!-- Header -->
            <FormHeader>
                <div class="ml-auto flex shrink-0 items-center gap-2">
                    <Button type="button" size="sm" :disabled="!canSave" @click="saveItinerary">
                        <Loader2 v-if="isSaving" class="size-4 animate-spin" />

                        {{ isSaving ? 'Saving...' : 'Save' }}
                    </Button>
                </div>
            </FormHeader>

            <!-- Body -->
            <FormBody>
                <FormNav class="flex items-center justify-between">
                    <div class="flex w-full flex-col px-3 py-3">
                        <div class="flex items-center gap-2">
                            <ListOrdered class="size-4 text-primary" />

                            <span class="text-lg font-semibold">
                                Daily Schedule
                            </span>
                        </div>

                        <p class="text-xs leading-relaxed text-muted-foreground">
                            Organize the daily activities and schedule of your tour.
                        </p>
                    </div>

                    <Button type="button" size="sm" variant="outline" class="gap-2 border border-zinc-500"
                        :disabled="isSaving" @click="addDay">
                        <Plus class="size-4" />
                        Add Day
                    </Button>
                </FormNav>


                <FormField>
                    <div class="w-full space-y-5">

                        <!-- Empty -->
                        <EmptyItinerary v-if="!dayCount" />

                        <!-- Day List -->
                        <div v-else class="space-y-4">

                            <article v-for="(day, index) in form" :key="day.clientKey"
                                class="overflow-hidden rounded-xl border bg-card">
                                <!-- Day Header -->
                                <div class="flex items-center justify-between gap-3 border-b bg-muted/20 px-4 py-3">

                                    <div class="flex min-w-0 items-center gap-3">
                                        <div
                                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-sm font-bold text-primary ring-1 ring-primary/10">
                                            {{ String(day.day_no).padStart(2, '0') }}
                                        </div>

                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2">
                                                <h3 class="text-sm font-semibold">
                                                    Day {{ day.day_no }}
                                                </h3>

                                                <span v-if="!day.title.trim()"
                                                    class="rounded-full bg-amber-500/10 px-2 py-0.5 text-[10px] font-medium text-amber-600 dark:text-amber-400">
                                                    Needs title
                                                </span>
                                            </div>

                                            <p class="truncate text-xs text-muted-foreground">
                                                {{ day.title || 'Untitled itinerary day' }}
                                            </p>
                                        </div>
                                    </div>

                                    <ItemAction :index="index" :item-count="dayCount" :loading="isSaving"
                                        @move-day="moveDay" @remove-day="removeDay" />
                                </div>

                                <!-- Day Form -->
                                <div class="space-y-2 p-4 sm:p-5 bg-zinc-100">

                                    <div class="space-y-1">
                                        <Label :for="`itinerary-title-${day.clientKey}`" title="Day Title" required />

                                        <Input :id="`itinerary-title-${day.clientKey}`" v-model="day.title"
                                            :disabled="isSaving" placeholder="e.g. Arrival and City Tour"
                                            class="text-sm" />
                                    </div>

                                    <div class="space-y-1">
                                        <Label :for="`itinerary-activities-${day.clientKey}`"
                                            title=" Activities and Schedule" />

                                        <TextArea :id="`itinerary-activities-${day.clientKey}`" v-model="day.activities"
                                            :disabled="isSaving"
                                            :placeholder="`Describe the activities for Day ${day.day_no}...`"
                                            class="text-sm" />

                                        <p class="text-xs text-muted-foreground">
                                            Include destinations, activities, and important schedule details.
                                        </p>
                                    </div>

                                </div>
                            </article>

                        </div>

                        <!-- Validation -->
                        <p v-if="hasInvalidTitles" class="text-xs text-amber-600 dark:text-amber-400">
                            Please provide a title for every itinerary day before saving.
                        </p>

                    </div>
                </FormField>
            </FormBody>
        </FormMain>
    </AppLayout>
</template>
