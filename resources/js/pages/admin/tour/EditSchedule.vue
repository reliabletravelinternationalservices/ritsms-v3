<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import type { BreadcrumbItem } from '@/types'
import { truncateText } from '@/lib/utils'
import {
    CalendarDays,
    Settings2,
} from '@lucide/vue'

import { Button } from '@/components/ui/button'
import { Checkbox } from '@/components/ui/checkbox'

import FormMain from '@/components/form/tour/FormMain.vue'
import FormHeader from '@/components/form/tour/FormHeader.vue'
import FormBody from '@/components/form/tour/FormBody.vue'
import FormNav from '@/components/form/tour/FormNav.vue'
import FormField from '@/components/form/tour/FormField.vue'
import Label from '@/components/form/Label.vue'
import ScrollToTopButton from '@/components/ScrollToTopButton.vue'
import CurrencyInput from '@/components/CurrencyInput.vue'
import SelectDateModal from '@/components/edit-tour-schedules/modal/SelectDateModal.vue'
import NavContent from '@/components/edit-tour-schedules/NavContent.vue'
import PricingSection from '@/components/edit-tour-schedules/PricingSection.vue'
import DepartureAccordion from '@/components/edit-tour-schedules/DepartureAccordion .vue'
import { Schedule } from '@/types/schedule'
import { useEditSchedule } from '@/composables/tour/tour-schedule/useEditSchedule'
import { router } from '@inertiajs/vue3'
import { toast } from 'vue-sonner'
import { ref } from 'vue'


// --------------------------------------------------
// Props
// --------------------------------------------------

interface Props {
    tour: {
        id: number
        name: string
        duration: number
    }
    schedules: Schedule[]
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
        title: truncateText(props.tour.name),
        href: route('admin.tours.view.index', { tour: props.tour.id }),
    },
    {
        title: 'Manage Schedules',
        href: '',
    },
]


const {
    isCustomized,
    isDepartureModalOpen,
    departureSchedules,
    defaultPrice,
    isNoDate,
    toggleSelectDate,
    addSchedules,
    updatePrice,
    removeSchedule,
} = useEditSchedule(
    () => props.tour.duration,
    () => props.schedules,
)

const loading = ref(false)

function saveSchedules() {
    const schedules = departureSchedules.value.map((schedule) => ({
        id: schedule.id,
        departure_date: schedule.departureDate,
        return_date: schedule.returnDate,
        price: isCustomized.value ? schedule.price : defaultPrice.value,
    }))

    router.put(
        route('admin.tours.schedules.edit.update', {
            tour: props.tour.id,
        }),
        { schedules },
        {
            preserveScroll: true,

            onStart: () => {
                loading.value = true
            },

            onSuccess: () => {
                toast.success('Schedules saved successfully.')
            },

            onError: (errors) => {
                toast.error(
                    errors.schedules ??
                    'Failed to update schedules.',
                )
            },

            onFinish: () => {
                loading.value = false
            },
        },
    )
}

</script>

<template>

    <Head title="Edit Schedules" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <FormMain>

            <!-- Header -->
            <FormHeader>
                <div class="ml-auto flex items-center gap-2">
                    <Button type="button" size="sm" :disabled="loading" @click="saveSchedules">
                        {{ loading ? 'Saving...' : 'Save Changes' }}
                    </Button>
                </div>
            </FormHeader>

            <FormBody>

                <FormNav class="flex items-center justify-between">
                    <NavContent @open="toggleSelectDate" />
                </FormNav>

                <FormField>
                    <div class="w-full space-y-6">
                        <PricingSection>
                            <div class="flex items-center justify-between  border-b-2 border-foreground py-2">
                                <div class="flex items-center gap-2">
                                    <CalendarDays class="size-4" />
                                    <h2 class="text-sm font-bold uppercase">
                                        Dates & Pricing
                                    </h2>
                                    <span class="rounded-full bg-muted px-2 py-0.5 text-[10px] font-semibold">
                                        {{ departureSchedules.length }} departure
                                    </span>
                                </div>

                                <div class="flex items-center gap-2">
                                    <Settings2 class="size-4 text-muted-foreground" />
                                    <Checkbox id="customize" v-model:checked="isCustomized" />
                                    <Label for="customize" title="Customize" />
                                </div>
                            </div>

                            <div>
                                <div v-if="!isCustomized" class="rounded-lg border bg-muted/20 p-3">
                                    <p class="text-xs leading-relaxed text-muted-foreground">
                                        All departure dates will use the default
                                        pricing, passenger limits, and flight
                                        information configured above.
                                    </p>
                                </div>

                                <div v-else class="rounded-lg border bg-muted/20 p-3">
                                    <div class="flex items-start gap-2">
                                        <Settings2 class="mt-0.5 size-4 shrink-0 text-primary" />

                                        <p class="text-xs leading-relaxed text-muted-foreground">
                                            Customized scheduling allows you
                                            to set different prices, passenger
                                            limits, and flight details for
                                            each departure date.
                                        </p>
                                    </div>

                                </div>
                            </div>

                            <div v-if="!isCustomized && !isNoDate"
                                class="space-y-5 rounded-xl border bg-card p-4 sm:p-5">

                                <!-- Default Pricing -->
                                <div class="space-y-4">

                                    <div class="flex items-center gap-2">

                                        <h3 class="text-sm font-semibold">
                                            Default Pricing
                                        </h3>

                                        <span class="rounded-full bg-muted px-2 py-0.5 text-[10px] font-medium">
                                            Default
                                        </span>
                                    </div>

                                    <!-- Pricing -->
                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                                        <div class="space-y-2">
                                            <Label title="Price" required />
                                            <CurrencyInput v-model="defaultPrice" min="0" placeholder="0.00" />
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </PricingSection>

                        <!-- ================================= -->
                        <!-- SCHEDULES -->
                        <!-- ================================= -->

                        <section class="space-y-4">

                            <!-- No Departure Dates -->
                            <div v-if="isNoDate"
                                class="flex min-h-44 flex-col items-center justify-center rounded-xl border border-dashed p-6 text-center">
                                <div class="mb-3 flex size-12 items-center justify-center rounded-xl bg-muted">
                                    <CalendarDays class="size-5 text-muted-foreground" />
                                </div>

                                <h3 class="text-sm font-semibold">
                                    No departure dates selected
                                </h3>

                                <p class="mt-1 text-xs text-muted-foreground">
                                    Select departure dates above to configure
                                    your tour schedules.
                                </p>
                            </div>

                            <!-- Customized Schedule -->

                            <div v-else class="space-y-4">

                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-sm font-semibold">Customized Departures</h3>
                                        <p class="text-xs text-muted-foreground">
                                            Configure pricing for each departure date.
                                        </p>
                                    </div>

                                    <span
                                        class="rounded-full bg-primary/10 px-3 py-1 text-xs font-semibold text-primary">
                                        {{ departureSchedules.length }} Schedules
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 gap-3 lg:grid-cols-2">

                                    <DepartureAccordion :schedules="departureSchedules" :customize="isCustomized"
                                        :default-price="defaultPrice" @update-price="updatePrice"
                                        @remove="removeSchedule" />

                                </div>
                            </div>
                        </section>

                    </div>
                </FormField>
            </FormBody>
        </FormMain>

        <ScrollToTopButton />
        <SelectDateModal v-model:open="isDepartureModalOpen" @add="addSchedules" />

    </AppLayout>
</template>
