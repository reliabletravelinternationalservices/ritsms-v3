<script setup lang="ts">
import { formatDateString } from '@/lib/utils'

import {
    CalendarDays,
    ArrowRight,
    CalendarCheck,
    Trash2,
} from '@lucide/vue'

import { Button } from '@/components/ui/button'
import Label from '@/components/form/Label.vue'
import CurrencyInput from '@/components/CurrencyInput.vue'
import { Accordion, AccordionContent, AccordionItem, AccordionTrigger } from '@/components/ui/accordion'
import { RefSchedule } from '@/composables/tour/tour-schedule/useEditSchedule'

defineProps<{ schedules: RefSchedule[], customize: boolean, defaultPrice: number | null }>()

const emit = defineEmits<{
    remove: [index: number],
    updatePrice: [value: number, index: number]
}>()

</script>

<template>
    <Accordion v-for="(schedule, index) in schedules" :key="schedule.departureDate + index" type="single" collapsible
        class="h-fit">
        <AccordionItem :value="schedule.departureDate" class="overflow-hidden rounded-xl border bg-card">
            <!-- Header -->
            <AccordionTrigger class="gap-3 px-4 py-4 text-left hover:no-underline hover:bg-muted/30">
                <div class="flex min-w-0 flex-1 items-center gap-3">

                    <div
                        class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <CalendarDays class="size-5" />
                    </div>

                    <div class="min-w-0 flex-1 space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-semibold">
                                Departure {{ index + 1 }}
                            </span>

                            <span v-if="customize"
                                class="rounded-full bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">
                                Customized
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5 text-xs text-muted-foreground">
                            <span>{{ formatDateString(schedule.departureDate) }}</span>
                            <ArrowRight class="size-3" />
                            <span>{{ formatDateString(schedule.returnDate) }}</span>
                        </div>
                    </div>

                    <div class="hidden shrink-0 text-right sm:block">
                        <p class="text-[10px] text-muted-foreground">
                            Base Price
                        </p>

                        <p v-if="customize" class="text-sm font-semibold tabular-nums">
                            {{ `₱${Number(schedule.price).toLocaleString('en-PH', {
                                minimumFractionDigits: 2
                            })}` }}
                        </p>
                        <p v-else class="text-sm font-semibold tabular-nums">
                            {{ `₱${Number(defaultPrice ?? 0).toLocaleString('en-PH', {
                                minimumFractionDigits: 2
                            })}` }}
                        </p>
                    </div>
                </div>
            </AccordionTrigger>

            <!-- Content -->
            <AccordionContent class="border-t bg-muted/20 px-4 pb-4 pt-4">

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div class="space-y-2">
                        <Label title="Departure Date" />

                        <div class="flex h-9 items-center gap-2 rounded-md border bg-background px-3 text-sm">
                            <CalendarDays class="size-4 text-muted-foreground" />
                            {{ formatDateString(schedule.departureDate) }}
                        </div>
                    </div>

                    <div class="space-y-2">
                        <Label title="Return Date" />

                        <div class="flex h-9 items-center gap-2 rounded-md border bg-background px-3 text-sm">
                            <CalendarCheck class="size-4 text-muted-foreground" />
                            {{ formatDateString(schedule.returnDate) }}
                        </div>
                    </div>

                    <div class="space-y-2 sm:col-span-2">
                        <Label title="Base Price" :required="customize"
                            :sub-title="!customize ? 'Default' : undefined" />

                        <CurrencyInput class="h-10 bg-background"
                            :model-value="customize ? schedule.price : defaultPrice"
                            @update:model-value="(value) => emit('updatePrice', value ?? 0, index)" type="number"
                            placeholder="0.00" min="0" :readonly="!customize" />
                    </div>
                </div>

                <div class="mt-4 flex justify-end border-t pt-3">
                    <Button type="button" variant="ghost" size="sm"
                        class="text-destructive hover:bg-destructive/10 hover:text-destructive"
                        @click="emit('remove', index)">
                        <Trash2 class="mr-1.5 size-4" />
                        Remove Schedule
                    </Button>
                </div>

            </AccordionContent>
        </AccordionItem>
    </Accordion>

</template>