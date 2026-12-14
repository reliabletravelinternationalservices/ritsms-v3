
import { ref } from 'vue'
import type { TourViewItinerary } from '@/types/tour'

interface Props {
    itinerary: TourViewItinerary[] | null
}

interface ItineraryForm extends Omit<TourViewItinerary, 'activities'> {
    activities: string
    clientKey: string
}

export const useEditItineraryForm = (
    props: Props,
) => {
    const form = ref<ItineraryForm[]>([])

    let nextKey = 0

    const openEditor = () => {
        form.value = (props.itinerary ?? []).map((item) => ({
            ...item,
            activities: item.activities ?? '',
            clientKey: `existing-${item.id}`,
        }))
    }

    const addDay = () => {
        form.value.push({
            id: 0,
            day_no: form.value.length + 1,
            title: '',
            activities: '',
            clientKey: `new-${++nextKey}`,
        })
    }

    const removeDay = (index: number) => {
        form.value.splice(index, 1)
        updateDayNumbers()
    }

    const updateDayNumbers = () => {
        form.value.forEach((day, index) => {
            day.day_no = index + 1
        })
    }

    const moveDay = (index: number, direction: -1 | 1) => {
        const targetIndex = index + direction

        if (targetIndex < 0 || targetIndex >= form.value.length) return

        const current = form.value[index]
        const target = form.value[targetIndex]

        if (!current || !target) return

        form.value[index] = target
        form.value[targetIndex] = current

        updateDayNumbers()
    }


    return {
        form,
        openEditor,
        addDay,
        removeDay,
        moveDay,
    }
}
