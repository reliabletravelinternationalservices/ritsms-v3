
import { computed, ref, toValue, watch } from 'vue'
import type { MaybeRefOrGetter } from 'vue'
import type { Schedule } from '@/types/schedule'

export interface RefSchedule {
    id: number | null
    departureDate: string
    returnDate: string
    price: number
}

export function useEditSchedule(
    duration: MaybeRefOrGetter<number>,
    initialSchedules: MaybeRefOrGetter<Schedule[]>,
) {
    // ---------------------------------------------
    // State
    // ---------------------------------------------


    const isCustomized = ref(false)

    const isDepartureModalOpen = ref(false)

    const departureSchedules = ref<RefSchedule[]>([])

    const defaultPrice = ref<number | null>(null)

    // ---------------------------------------------
    // Initialize Existing Schedules
    // ---------------------------------------------

    watch(
        () => toValue(initialSchedules),
        (schedules) => {
            departureSchedules.value = schedules.map(schedule => ({
                id: schedule.id,
                departureDate: schedule.departure_date,
                returnDate: schedule.return_date,
                price: Number(schedule.price),
            }))

            const prices = schedules.map(schedule => Number(schedule.price))

            const hasSamePrice = prices.length > 0
                && prices.every(price => price === prices[0])

            isCustomized.value = prices.length > 0 && !hasSamePrice

            defaultPrice.value = hasSamePrice
                ? prices[0]
                : null
        },
        { immediate: true },
    )

    // ---------------------------------------------
    // Modal
    // ---------------------------------------------

    function toggleSelectDate(value: boolean) {
        isDepartureModalOpen.value = value
    }

    // ---------------------------------------------
    // Date Helpers
    // ---------------------------------------------

    function addDays(date: string, days: number): string {
        const result = new Date(`${date}T00:00:00`)

        result.setDate(result.getDate() + days)

        const year = result.getFullYear()
        const month = String(result.getMonth() + 1).padStart(2, '0')
        const day = String(result.getDate()).padStart(2, '0')

        return `${year}-${month}-${day}`
    }

    // ---------------------------------------------
    // Add Schedules
    // ---------------------------------------------

    function addSchedules(dates: string[]) {
        const existingDates = new Set(
            departureSchedules.value.map(schedule => schedule.departureDate),
        )

        const data: RefSchedule[] = dates
            .filter(date => !existingDates.has(date))
            .map(date => ({
                id: null,
                departureDate: date,
                returnDate: addDays(date, Math.max(0, toValue(duration) - 1)),
                price: defaultPrice.value ?? 0,
            }))
        
        departureSchedules.value.push(...data)
    }

    // ---------------------------------------------
    // Pricing
    // ---------------------------------------------

    function updatePrice(value: number | null, index: number) {
        if (!isCustomized.value) return

        const schedule = departureSchedules.value[index]

        if (!schedule) return

        schedule.price = value ?? 0
    }

    // ---------------------------------------------
    // Remove Schedule
    // ---------------------------------------------

    function removeSchedule(index: number) {
        departureSchedules.value.splice(index, 1)
    }


    // ---------------------------------------------
    // Computed
    // ---------------------------------------------

    const isNoDate = computed(
        () => departureSchedules.value.length === 0,
    )

    return {
        isCustomized,
        isDepartureModalOpen,
        departureSchedules,
        defaultPrice,

        isNoDate,

        toggleSelectDate,
        addSchedules,
        updatePrice,
        removeSchedule,
    }
}
