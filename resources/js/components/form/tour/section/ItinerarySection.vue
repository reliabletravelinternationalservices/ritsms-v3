<script setup lang="ts">
import InputError from '@/components/InputError.vue'
import TextArea from '@/components/tiptap/TextArea.vue'
import Input from '@/components/ui/input/Input.vue'
import ButtonIcon from '@/components/ButtonIcon.vue'
import { Icon } from '@iconify/vue'
import { VueDraggable } from 'vue-draggable-plus'
import { useTourFormProvider } from '@/provider/form/tour/tour-form-provider'
import AppModal from '@/components/AppModal.vue'
import { computed, ref } from 'vue'
import { Pencil, Trash } from '@lucide/vue'
import { generateId } from '@/lib/utils'

interface Props {
    isLoading?: boolean
}

defineProps<Props>()


const { form, getValidationError } = useTourFormProvider()

const openItineraryModal = ref(false)

const selectedBatchIndex = ref<number | null>(null)
const selectedItineraryId = ref<string | null>(null)

const batchTitle = ref('')

const itineraryBatches = computed(() => form.itineraryBatch ?? [])

const selectedBatch = computed(() => {
    if (selectedBatchIndex.value === null) return null

    return itineraryBatches.value[selectedBatchIndex.value] ?? null
})

function openModal(value: boolean) {
    openItineraryModal.value = value
}

// ==========================================
// BATCH CRUD
// ==========================================

function addItineraryBatch() {
    form.itineraryBatch ??= []

    const index = form.itineraryBatch.push({
        title: 'New Batch',
        itinerary: [],
    }) - 1

    editItineraryBatch(index)
}

function editItineraryBatch(index: number) {
    const batch = form.itineraryBatch?.[index]

    if (!batch) return

    selectedBatchIndex.value = index
    batchTitle.value = batch.title

    openModal(true)
}

function deleteItineraryBatch(index: number) {
    const batches = form.itineraryBatch

    if (!batches?.[index]) return

    batches.splice(index, 1)

    if (batches.length === 0) {
        form.itineraryBatch = undefined
        selectedBatchIndex.value = null
        selectedItineraryId.value = null
        openModal(false)
        return
    }

    if (selectedBatchIndex.value === index) {
        selectedBatchIndex.value = null
        selectedItineraryId.value = null
        openModal(false)
    } else if (
        selectedBatchIndex.value !== null &&
        selectedBatchIndex.value > index
    ) {
        selectedBatchIndex.value--
    }
}

// ==========================================
// ITINERARY CRUD
// ==========================================

function addItinerary() {
    if (!selectedBatch.value) return

    const itinerary = selectedBatch.value.itinerary

    itinerary.push({
        _id: generateId(),
        day_no: itinerary.length + 1,
        title: '',
    })
}


function deleteItinerary(id: string) {
    if (!selectedBatch.value) return

    const itinerary = selectedBatch.value.itinerary

    const index = itinerary.findIndex(item => item._id === id)

    if (index === -1) return

    itinerary.splice(index, 1)

    // Recalculate day numbers
    itinerary.forEach((item, index) => {
        item.day_no = index + 1
    })

    if (selectedItineraryId.value === id) {
        selectedItineraryId.value = null
    }
}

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
                            <div class="space-y-2">
                                <label :for="`day-${itinerary._id}-title`" class="block text-sm text-muted-foreground">
                                    Title <span class="text-red-600">*</span>
                                </label>

                                <Input :id="`day-${itinerary._id}-title`" v-model="itinerary.title"
                                    :disabled="isLoading" :placeholder="`Enter day ${itinerary.day_no} title`"
                                    class="font-roboto text-xs" />

                                <InputError :message="getValidationError(`itinerary.${index}.title`)" />
                            </div>

                            <!-- ACTIVITIES -->
                            <div class="space-y-2">
                                <label :for="`day-${itinerary._id}-activities`"
                                    class="block text-sm text-muted-foreground">
                                    Activities
                                </label>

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
