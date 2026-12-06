<script setup lang="ts">
import InputError from '@/components/InputError.vue'
import TextArea from '@/components/tiptap/TextArea.vue'
import Input from '@/components/ui/input/Input.vue'
import ButtonIcon from '@/components/ButtonIcon.vue'
import { Icon } from '@iconify/vue'
import { VueDraggable } from 'vue-draggable-plus'
import { useTourFormProvider } from '@/provider/form/tour/tour-form-provider'

interface Props {
    isLoading?: boolean
}

defineProps<Props>()

const { form, getValidationError } = useTourFormProvider()
</script>

<template>
    <div class="space-y-6">
        <div class="space-y-2">
            <!-- SECTION HEADER -->
            <div
                class="flex w-full items-center justify-between border-b-2 border-foreground py-2 text-md font-bold uppercase">
                <span>ITINERARIES</span>

                <span class="text-muted-foreground">
                    * {{ form.itinerary?.length ?? 0 }} days
                </span>
            </div>

            <!-- EMPTY STATE -->
            <div v-if="!form.itinerary"
                class="flex min-h-40 flex-col items-center justify-center rounded-md border border-dashed border-border p-4 text-center">
                <div class="mb-2 rounded-full bg-muted p-3">
                    <Icon icon="lucide:calendar-days" class="size-5 text-muted-foreground" />
                </div>

                <p class="text-sm font-medium text-foreground">
                    Select a tour duration
                </p>

                <p class="mt-1 text-xs text-muted-foreground">
                    Tour itineraries will appear here once you select the
                    duration.
                </p>
            </div>

            <!-- ITINERARIES -->
            <VueDraggable v-else v-model="form.itinerary" item-key="_id" :animation="150" handle=".drag-handle"
                class="flex flex-col gap-4 p-4" :disabled="isLoading">
                <div v-for="(itinerary, index) in form.itinerary" :key="itinerary._id"
                    class="space-y-3 rounded-md border border-border p-4">
                    <!-- DAY HEADER -->
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-2">
                            <button :disabled="isLoading" type="button"
                                class="drag-handle cursor-grab touch-none text-muted-foreground hover:text-foreground active:cursor-grabbing"
                                title="Drag to reorder">
                                <Icon icon="lucide:grip-vertical" class="size-5" />
                            </button>

                            <span class="text-sm font-bold uppercase text-muted-foreground">
                                DAY {{ itinerary.day_no }}
                            </span>
                        </div>

                        <ButtonIcon type="button" :disabled="isLoading" @click="console.log('remove itinerary')"
                            icon="lucide:trash-2" class="bg-transparent text-red-600 hover:bg-red-50" />
                    </div>

                    <!-- TITLE -->
                    <div class="space-y-2">
                        <label :for="`day-${itinerary._id}-title`" class="block text-sm font-medium">
                            Title <span class="text-red-600">*</span>
                        </label>

                        <Input :id="`day-${itinerary._id}-title`" v-model="itinerary.title" :disabled="isLoading"
                            placeholder="Enter day title" class="font-roboto text-sm" />

                        <InputError :message="getValidationError(`itinerary.${index}.title`)" />
                    </div>

                    <!-- ACTIVITIES -->
                    <div class="space-y-2">
                        <label :for="`day-${itinerary._id}-activities`" class="block text-sm font-medium">
                            Activities <span class="text-red-600">*</span>
                        </label>

                        <TextArea v-model="itinerary.activities" :disabled="isLoading" placeholder="Enter activities"
                            class="font-roboto text-sm" />

                        <InputError :message="getValidationError(`itinerary.${index}.activities`)" />
                    </div>
                </div>
            </VueDraggable>

            <!-- ADD DAY -->
            <div class="w-full">
                <button :disabled="isLoading" type="button" @click="console.log('ADD ITINERARY')"
                    class="w-full rounded-md border-2 border-dashed border-border bg-[rgb(var(--color-primary)/0.04)] px-4 py-2.5 text-sm font-medium text-[rgb(var(--color-primary))] transition-all duration-150 hover:bg-[rgb(var(--color-primary)/0.08)]">
                    + Add Day
                </button>
            </div>
        </div>
    </div>
</template>
