<script setup lang="ts">
import InputError from '@/components/InputError.vue'
import TextArea from '@/components/tiptap/TextArea.vue'
import Input from '@/components/ui/input/Input.vue'
import ButtonIcon from '@/components/ButtonIcon.vue'
import { Icon } from '@iconify/vue'
import { VueDraggable } from 'vue-draggable-plus'
import AppModal from '@/components/AppModal.vue'
import { Pencil, Trash } from '@lucide/vue'
import { useItineraryForm } from '@/composables/tour/useItineraryForm.js'
import Label from '../../Label.vue'

interface Props {
    isLoading?: boolean
}

defineProps<Props>()

const {
    form,

    // State
    openItineraryModal,

    // Computed
    selectedBatch,

    // Modal
    openModal,

    // Batch CRUD
    addItineraryBatch,
    editItineraryBatch,
    deleteItineraryBatch,

    // Itinerary CRUD
    addItinerary,
    deleteItinerary,

    getValidationError
} = useItineraryForm()
</script>

<template>
    <div class="space-y-6">
        <div class="space-y-2">
            <!-- SECTION HEADER -->
            <div
                class="flex w-full items-center justify-between border-b-2 border-foreground py-2 text-md font-bold uppercase">
                <span>ITINERARIES</span>

                <span class="text-muted-foreground">
                    * {{ form.overview.duration ?? 0 }} Total days duration
                </span>
            </div>

            <!-- EMPTY STATE -->
            <div v-if="!form.itineraryBatch"
                class="flex min-h-40 flex-col items-center justify-center rounded-md border border-dashed border-border p-4 text-center">
                <div class="mb-2 rounded-full bg-muted p-3">
                    <Icon icon="lucide:calendar-days" class="size-5 text-muted-foreground" />
                </div>

                <p class="text-sm font-medium text-foreground">
                    Add Itinerary Batch
                </p>

                <p class="mt-1 text-xs text-muted-foreground">
                    Tour itineraries will appear here once you add a batch of itinerary
                </p>
            </div>

            <div v-else class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div v-for="(batch, index) in form.itineraryBatch" :key="index"
                    class="relative flex min-w-0 flex-col rounded-md border border-border p-4 pr-20">
                    <span class="text-lg font-bold">{{ batch.title }}</span>
                    <span class="text-sm text-muted-foreground">
                        {{ batch.itinerary.length }} days itinerary
                    </span>

                    <!-- Actions -->
                    <div class="absolute right-3 top-3 flex items-center gap-1">
                        <button type="button"
                            class="inline-flex size-8 items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-muted hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            aria-label="Edit itinerary">
                            <Pencil class="size-4" @click="editItineraryBatch(index)" />
                        </button>

                        <button type="button"
                            class="inline-flex size-8 items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-destructive/10 hover:text-destructive focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-destructive"
                            aria-label="Delete itinerary" @click="deleteItineraryBatch(index)">
                            <Trash class=" size-4" />
                        </button>
                    </div>
                </div>
            </div>

            <!-- ADD BATCH -->
            <div class="w-full">
                <button :disabled="isLoading" type="button" @click="addItineraryBatch"
                    class="w-full rounded-md border-2 border-dashed border-border bg-[rgb(var(--color-primary)/0.04)] px-4 py-2.5 text-sm font-medium text-[rgb(var(--color-primary))] transition-all duration-150 hover:bg-[rgb(var(--color-primary)/0.08)]">
                    + Add Itinerary Batch
                </button>
            </div>
        </div>
    </div>
    <AppModal :width="'extra-large'" @update:open="openModal" :open="openItineraryModal">
        <template #content>
            <div v-if="selectedBatch" class="space-y-6">
                <div class="space-y-6">
                    <!-- SECTION HEADER -->
                    <div class="space-y-2">
                        <Input :id="`batch-title`" v-model="selectedBatch.title" :disabled="isLoading"
                            placeholder="Enter Batch title" class="font-roboto text-sm font-bold" />

                        <!-- <InputError :message="getValidationError(`itinerary_batch.title`)" /> -->
                    </div>

                    <!-- ITINERARIES -->
                    <VueDraggable v-model="selectedBatch.itinerary" item-key="_id" :animation="150"
                        handle=".drag-handle" class="flex flex-col gap-4" :disabled="isLoading">
                        <div v-for="(itinerary, index) in selectedBatch.itinerary" :key="itinerary._id"
                            class="space-y-3 rounded-md p-4 bg-zinc-100">
                            <!-- DAY HEADER -->
                            <div class="flex items-center justify-between">
                                <button :disabled="isLoading" type="button"
                                    class="drag-handle cursor-grab touch-none text-muted-foreground hover:text-foreground active:cursor-grabbing"
                                    title="Drag to reorder">
                                    <Icon icon="lucide:grip-vertical" class="size-5" />
                                </button>

                                <ButtonIcon type="button" :disabled="isLoading" @click="deleteItinerary(itinerary._id)"
                                    icon="lucide:trash-2" class="bg-transparent text-red-600 hover:bg-red-50" />
                            </div>

                            <!-- TITLE -->
                            <div class="space-y-1">
                                <Label :for="`day-${itinerary._id}-title`" title="Title" required />
                                <Input :id="`day-${itinerary._id}-title`" v-model="itinerary.title"
                                    :disabled="isLoading" :placeholder="`Enter day ${itinerary.day_no} title`"
                                    class="font-roboto text-xs" />

                                <InputError :message="getValidationError(`itinerary.${index}.title`)" />
                            </div>

                            <!-- ACTIVITIES -->
                            <div class="space-y-1">
                                <Label :for="`day-${itinerary._id}-activities`" title="Activities" />

                                <TextArea v-model="itinerary.activities" :disabled="isLoading"
                                    placeholder="Enter activities" class="font-roboto text-xs" />

                                <InputError :message="getValidationError(`itinerary.${index}.activities`)" />
                            </div>
                        </div>
                    </VueDraggable>

                    <!-- ADD DAY -->
                    <div class="w-full">
                        <button :disabled="isLoading" type="button" @click="addItinerary"
                            class="w-full rounded-md border-2 border-dashed border-border bg-[rgb(var(--color-primary)/0.04)] px-4 py-2.5 text-sm font-medium text-[rgb(var(--color-primary))] transition-all duration-150 hover:bg-[rgb(var(--color-primary)/0.08)]">
                            + Add Itinerary
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </AppModal>
</template>
