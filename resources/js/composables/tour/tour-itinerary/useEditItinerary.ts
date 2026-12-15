import { computed, ref } from 'vue'
import { router } from '@inertiajs/vue3'
import { toast } from 'vue-sonner'

// --------------------------------------------------
// Types
// --------------------------------------------------

export interface Itinerary {
    id?: number
    day_no: number
    title: string
    activities: string | null
}

export interface ItineraryForm extends Itinerary {
    clientKey: string
    activities: string
}

// --------------------------------------------------
// Composable
// --------------------------------------------------

export function useEditItinerary(
    tourId: number,
    initialItinerary: Itinerary[],
) {
    // State
    const isSaving = ref(false)
    let nextClientKey = 0

    const form = ref<ItineraryForm[]>(
        (initialItinerary ?? []).map((item, index) => ({
            id: item.id,
            day_no: item.day_no,
            title: item.title ?? '',
            activities: item.activities ?? '',
            clientKey: `existing-${item.id ?? index}`,
        }))
    )

    // Computed
    const dayCount = computed(() => form.value.length)

    const hasInvalidTitles = computed(() =>
        form.value.some(day => !day.title.trim())
    )

    const canSave = computed(() =>
        !isSaving.value && !hasInvalidTitles.value
    )

    // Helpers
    function renumberDays() {
        form.value.forEach((day, index) => {
            day.day_no = index + 1
        })
    }

    // Day Actions
    function addDay() {
        if (isSaving.value) return

        form.value.push({
            day_no: form.value.length + 1,
            title: '',
            activities: '',
            clientKey: `new-${++nextClientKey}`,
        })
    }

    function removeDay(index: number) {
        if (isSaving.value || !form.value[index]) return

        form.value.splice(index, 1)

        renumberDays()
    }

    function moveDay(index: number, direction: -1 | 1) {
        if (isSaving.value) return

        const targetIndex = index + direction

        if (targetIndex < 0 || targetIndex >= form.value.length) {
            return
        }

        const [day] = form.value.splice(index, 1)

        if (!day) return

        form.value.splice(targetIndex, 0, day)

        renumberDays()
    }

    // Save
    function saveItinerary() {
        if (!canSave.value) return

        const itinerary = form.value.map(day => ({
            ...(day.id !== undefined ? { id: day.id } : {}),
            day_no: day.day_no,
            title: day.title.trim(),
            activities: day.activities.trim() || null,
        }))

        router.put(
            route('admin.tours.itinerary.edit.update', {
                tour: tourId,
            }),
            { itinerary },
            {
                preserveScroll: true,

                onStart: () => {
                    isSaving.value = true
                },

                onSuccess: ()=>{
                    toast.success('Itinerary saved successfully')
                },

                onError: (errors) => {
                    toast.error(errors.itinerary ?? 'Failed to update itinerary.')
                },
                
                onFinish: () => {
                    isSaving.value = false
                },
            }
        )
    }

    return {
        // State
        form,
        isSaving,

        // Computed
        dayCount,
        hasInvalidTitles,
        canSave,

        // Actions
        addDay,
        removeDay,
        moveDay,
        saveItinerary,
    }
}
