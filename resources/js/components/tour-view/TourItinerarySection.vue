<script setup lang="ts">
import { ref } from 'vue'
import type { TourViewItinerary } from '@/types/tour'

import {
    Pencil,
    Map,
    CalendarDays,
} from '@lucide/vue'

import { Button } from '@/components/ui/button'
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from '@/components/ui/card'

import EditItineraryModal from './modal/EditItineraryModal.vue'

interface Props {
    itinerary: TourViewItinerary[] | null
}

const props = defineProps<Props>()

const emit = defineEmits<{
    save: [itinerary: TourViewItinerary[]]
}>()

const editModal = ref<InstanceType<typeof EditItineraryModal> | null>(null)

const openEditor = () => {
    editModal.value?.openEditor()
}
</script>

<template>
    <Card class="overflow-hidden border-border/70 shadow-sm">
        <CardHeader class="flex flex-row items-center justify-between gap-3 border-b px-5 py-4">
            <CardTitle class="flex items-center gap-3 text-base">
                <span
                    class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400">
                    <Map class="size-5" />
                </span>

                <div class="min-w-0">
                    <p class="font-semibold">Tour Itinerary</p>
                    <p class="text-xs font-normal text-muted-foreground">
                        Day-by-day travel activities
                    </p>
                </div>
            </CardTitle>

            <Button variant="outline" size="sm" class="shrink-0 gap-2" @click="openEditor">
                <Pencil class="size-4" />
                <span class="hidden sm:inline">Edit Itinerary</span>
                <span class="sm:hidden">Edit</span>
            </Button>
        </CardHeader>

        <CardContent class="p-5">
            <template v-if="props.itinerary?.length">
                <div class="mb-6 flex items-center gap-2 text-xs text-muted-foreground">
                    <CalendarDays class="size-4" />
                    <span>
                        {{ props.itinerary.length }}
                        {{ props.itinerary.length === 1 ? 'Day' : 'Days' }}
                        of activities
                    </span>
                </div>

                <div class="space-y-0">
                    <div v-for="(item, index) in props.itinerary" :key="item.id"
                        class="relative flex gap-4 pb-7 last:pb-0">
                        <div class="flex w-12 shrink-0 flex-col items-center">
                            <div
                                class="z-10 flex size-10 items-center justify-center rounded-xl border border-blue-500/20 bg-blue-500/10 text-sm font-bold text-blue-600 dark:text-blue-400">
                                {{ String(item.day_no).padStart(2, '0') }}
                            </div>

                            <div v-if="index !== props.itinerary.length - 1" class="mt-2 w-px flex-1 bg-border" />
                        </div>

                        <div class="min-w-0 flex-1 pb-1">
                            <div class="mb-3 flex flex-wrap items-center gap-2">
                                <h3 class="text-sm font-semibold">
                                    {{ item.title || `Day ${item.day_no}` }}
                                </h3>

                                <span
                                    class="rounded-md bg-muted px-2 py-0.5 text-[10px] font-medium text-muted-foreground">
                                    DAY {{ item.day_no }}
                                </span>
                            </div>

                            <div v-if="item.activities"
                                class="prose prose-sm max-w-none break-words text-sm text-muted-foreground dark:prose-invert prose-p:my-2 prose-ul:my-2 prose-ol:my-2 prose-li:my-1 prose-headings:mb-2 prose-headings:mt-4 prose-headings:text-foreground prose-strong:text-foreground prose-img:rounded-lg prose-a:text-primary"
                                v-html="item.activities" />

                            <p v-else class="text-sm italic text-muted-foreground">
                                No activities provided for this day.
                            </p>
                        </div>
                    </div>
                </div>
            </template>

            <div v-else
                class="flex flex-col items-center justify-center rounded-xl border border-dashed py-12 text-center">
                <span class="mb-3 flex size-12 items-center justify-center rounded-full bg-muted">
                    <Map class="size-5 text-muted-foreground" />
                </span>

                <p class="text-sm font-medium">No itinerary available</p>
                <p class="mt-1 text-xs text-muted-foreground">
                    Add day-by-day activities to show the tour itinerary.
                </p>
            </div>
        </CardContent>
    </Card>

    <EditItineraryModal ref="editModal" :itinerary="props.itinerary" @save="emit('save', $event)" />
</template>
