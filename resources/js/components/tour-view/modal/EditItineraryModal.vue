<script setup lang="ts">
import type { TourViewItinerary } from '@/types/tour'

import {
    CalendarDays,
    Plus,
    Trash2,
    ChevronUp,
    ChevronDown,
    Loader2,
} from '@lucide/vue'

import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'

import AppModal from '@/components/AppModal.vue'
import TextArea from '@/components/tiptap/TextArea.vue'

import { useEditItineraryForm } from '@/composables/tour/tour-view/useEditItineraryForm'

const props = withDefaults(defineProps<{
    loading?: boolean
    open: boolean
    itinerary: TourViewItinerary[] | null
}>(), {
    loading: false
})

const emit = defineEmits<{
    'update:open': [value: boolean]
    save: [itinerary: TourViewItinerary[]]
}>()

const {
    form,
    addDay,
    removeDay,
    moveDay,
    openEditor,
} = useEditItineraryForm(props)



const saveItinerary = () => {
    if (!form.value.length) return
    if (form.value.some(day => !day.title.trim())) return

    const itinerary: TourViewItinerary[] = form.value.map(day => ({
        id: day.id,
        day_no: day.day_no,
        title: day.title.trim(),
        activities: day.activities,
    }))

    emit('save', itinerary)
    emit('update:open', false)
}

defineExpose({
    openEditor,
})
</script>

<template>
    <AppModal :open="props.open" @update:open="emit('update:open', $event)" title="Edit Tour Itinerary"
        description="Organize the daily activities and schedule of your tour." width="extra-large" dismissible>
        <template #content>
            <div class="flex flex-col gap-4">
                <!-- Modal Toolbar -->
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold">Daily Schedule</p>
                        <p class="text-xs text-muted-foreground">
                            {{ form.length }} {{ form.length === 1 ? 'day' : 'days' }} added
                        </p>
                    </div>

                    <Button type="button" size="sm" variant="outline" class="gap-2" @click="addDay">
                        <Plus class="size-4" />
                        Add Day
                    </Button>
                </div>

                <!-- Itinerary Editor -->
                <div class="max-h-[55vh] space-y-3 overflow-y-auto pr-1">
                    <!-- Empty State -->
                    <div v-if="!form.length"
                        class="flex flex-col items-center justify-center rounded-xl border border-dashed py-12 text-center">
                        <CalendarDays class="mb-3 size-9 text-muted-foreground" />

                        <p class="text-sm font-semibold">
                            No itinerary days yet
                        </p>

                        <p class="mt-1 text-xs text-muted-foreground">
                            Start building your schedule by adding a day.
                        </p>

                        <Button type="button" size="sm" class="mt-4 gap-2" @click="addDay">
                            <Plus class="size-4" />
                            Add First Day
                        </Button>
                    </div>

                    <!-- Day Cards -->
                    <div v-for="(day, index) in form" :key="day.clientKey"
                        class="overflow-hidden rounded-xl border border-border bg-card">
                        <!-- Day Header -->
                        <div class="flex items-center justify-between gap-3 border-b bg-muted/30 px-3 py-2.5 sm:px-4">
                            <div class="flex min-w-0 items-center gap-3">
                                <span
                                    class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-sm font-bold text-primary">
                                    {{ String(day.day_no).padStart(2, '0') }}
                                </span>

                                <div class="min-w-0">
                                    <p class="text-sm font-semibold">
                                        Day {{ day.day_no }}
                                    </p>
                                    <p class="truncate text-xs text-muted-foreground">
                                        {{ day.title || 'Untitled itinerary day' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Day Actions -->
                            <div class="flex shrink-0 items-center gap-0.5">
                                <Button type="button" variant="ghost" size="icon" class="size-8" :disabled="index === 0"
                                    title="Move up" @click="moveDay(index, -1)">
                                    <ChevronUp class="size-4" />
                                </Button>

                                <Button type="button" variant="ghost" size="icon" class="size-8"
                                    :disabled="index === form.length - 1" title="Move down" @click="moveDay(index, 1)">
                                    <ChevronDown class="size-4" />
                                </Button>

                                <Button type="button" variant="ghost" size="icon"
                                    class="size-8 text-destructive hover:bg-destructive/10 hover:text-destructive"
                                    title="Remove day" @click="removeDay(index)">
                                    <Trash2 class="size-4" />
                                </Button>
                            </div>
                        </div>

                        <!-- Day Fields -->
                        <div class="space-y-4 p-3 sm:p-4">
                            <div class="space-y-2">
                                <label :for="`itinerary-title-${day.clientKey}`" class="text-sm font-medium">
                                    Day Title
                                    <span class="text-destructive">*</span>
                                </label>

                                <Input :id="`itinerary-title-${day.clientKey}`" v-model="day.title"
                                    :placeholder="`e.g. Day ${day.day_no} - Arrival and City Tour`" />
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-medium">
                                    Activities and Schedule
                                </label>

                                <TextArea v-model="day.activities"
                                    :placeholder="`Describe the activities for Day ${day.day_no}...`" />

                                <p class="text-xs text-muted-foreground">
                                    Include destinations, activities, and important schedule details.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Add Another Day -->
                    <Button v-if="form.length" type="button" variant="outline" class="w-full gap-2 border-dashed"
                        @click="addDay">
                        <Plus class="size-4" />
                        Add Another Day
                    </Button>
                </div>
            </div>
        </template>

        <template #footer>
            <div class="flex w-full items-center justify-between gap-3">
                <p class="hidden text-xs text-muted-foreground sm:block">
                    {{ form.length }} itinerary {{ form.length === 1 ? 'day' : 'days' }}
                </p>

                <div class="ml-auto flex items-center gap-2">
                    <Button type="button" variant="outline" :disabled="loading" @click="emit('update:open', false)">
                        Cancel
                    </Button>

                    <Button type="button" :disabled="loading || !form.length || form.some(day => !day.title.trim())"
                        @click="saveItinerary">
                        <Loader2 v-if="loading" class="size-4 animate-spin" />
                        <span>{{ loading ? 'Saving...' : 'Save Itinerary' }}</span>
                    </Button>
                </div>
            </div>
        </template>
    </AppModal>
</template>
