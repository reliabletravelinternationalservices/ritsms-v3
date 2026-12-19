<script setup lang="ts">
import AppModal from '@/components/AppModal.vue';
import MultiDatePicker from '@/components/MultiDatePicker.vue';
import { Button } from '@/components/ui/button';
import { formatDateString } from '@/lib/utils';
import { CalendarDays, Plus, RotateCcw, X } from '@lucide/vue';
import { computed, ref } from 'vue';


const showSelectDateModal = defineModel<boolean>('open', {
    default: false,
})


const dates = ref<string[]>([])

const emit = defineEmits<{
    add: [dates: string[]]
}>()

function addDates() {
    emit('add', dates.value)
    closeModal()
}

function removeDate(index: number) {
    dates.value.splice(index, 1)
}

function resetDates() {
    dates.value = []
}

function closeModal() {
    showSelectDateModal.value = false
    resetDates()
}

const isNoDate = computed(() => dates.value.length <= 0);
</script>

<template>
    <AppModal v-model:open="showSelectDateModal" title="Add Departure Dates"
        description="Choose the dates when this tour will be available for booking." dismissible>
        <div class="space-y-5">
            <!-- Calendar Selection -->
            <div class="rounded-xl border border-border p-4">
                <div class="mb-4 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <CalendarDays class="size-4 text-muted-foreground" />
                        <h3 class="text-sm font-semibold">Select dates</h3>
                    </div>

                    <Button v-if="isNoDate" type="button" variant="ghost" size="sm"
                        class="h-8 text-muted-foreground hover:text-destructive" @click="resetDates">
                        <RotateCcw class="mr-1.5 size-3.5" />
                        Reset
                    </Button>
                </div>

                <div class="flex justify-center">
                    <MultiDatePicker v-model="dates" />
                </div>

                <p class="mt-3 text-center text-xs text-muted-foreground">
                    Select multiple dates from the calendar.
                </p>
            </div>

            <!-- Selected Dates -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-semibold">Selected departures</h3>
                        <p class="text-xs text-muted-foreground">
                            Review your selected departure dates.
                        </p>
                    </div>

                    <span class="rounded-full bg-primary/10 px-3 py-1 text-xs font-semibold text-primary">
                        {{ dates.length }} selected
                    </span>
                </div>

                <div v-if="!isNoDate" class="flex max-h-36 flex-wrap gap-2 overflow-y-auto rounded-xl bg-muted/40 p-3">
                    <div v-for="(item, index) in dates" :key="index"
                        class="flex items-center gap-2 rounded-lg border bg-background py-2 pl-3 pr-1.5 text-sm shadow-sm">
                        <CalendarDays class="size-3.5 text-muted-foreground" />

                        <span class="font-medium">
                            {{ formatDateString(item) }}
                        </span>

                        <Button type="button" variant="ghost" size="icon"
                            class="size-7 text-muted-foreground hover:bg-destructive/10 hover:text-destructive"
                            @click="removeDate(index)">
                            <X class="size-3.5" />
                        </Button>
                    </div>
                </div>

                <div v-else
                    class="flex flex-col items-center justify-center rounded-xl border border-dashed py-7 text-center">
                    <CalendarDays class="mb-2 size-7 text-muted-foreground/50" />
                    <p class="text-sm font-medium text-muted-foreground">
                        No dates selected
                    </p>
                    <p class="text-xs text-muted-foreground">
                        Choose dates from the calendar above.
                    </p>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="flex items-center justify-end gap-2 border-t pt-4">
                <Button type="button" variant="outline" @click="closeModal">
                    Cancel
                </Button>

                <Button type="button" :disabled="isNoDate" @click="addDates">
                    <Plus class="mr-2 size-4" />
                    Add {{ dates.length || '' }} Departure Dates
                </Button>
            </div>
        </div>
    </AppModal>
</template>