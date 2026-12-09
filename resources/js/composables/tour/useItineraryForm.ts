
import { computed, ref } from 'vue'
import { useTourFormProvider } from '@/provider/form/tour/tour-form-provider'
import type { TourWithRelationship } from '@/types/form/tour'
import { generateId } from '@/lib/utils'

// Derive types directly from the tour form
type ItineraryBatch = NonNullable<
    TourWithRelationship['itineraryBatch']
>[number]

type Itinerary = ItineraryBatch['itinerary'][number]

export const useItineraryForm = () => {
    const { form, getValidationError } = useTourFormProvider()

    // ==========================================
    // STATE
    // ==========================================

    const openItineraryModal = ref<boolean>(false)

    const selectedBatchIndex = ref<number | null>(null)
    const selectedItineraryId = ref<string | null>(null)

    const batchTitle = ref<string>('')

    // ==========================================
    // COMPUTED
    // ==========================================

    const itineraryBatches = computed<ItineraryBatch[]>(
        () => form.itineraryBatch ?? [],
    )

    const selectedBatch = computed<ItineraryBatch | null>(() => {
        const index = selectedBatchIndex.value

        if (index === null) return null

        return itineraryBatches.value[index] ?? null
    })


    // ==========================================
    // MODAL
    // ==========================================

    function openModal(value: boolean): void {
        openItineraryModal.value = value
    }

    // ==========================================
    // BATCH CRUD
    // ==========================================

    function addItineraryBatch(): void {
        form.itineraryBatch ??= []

        const index = form.itineraryBatch.push({
            title: 'New Batch',
            itinerary: [],
        }) - 1

        editItineraryBatch(index)
    }

    function editItineraryBatch(index: number): void {
        const batch = form.itineraryBatch?.[index]

        if (!batch) return

        selectedBatchIndex.value = index
        batchTitle.value = batch.title

        openModal(true)
    }

    function deleteItineraryBatch(index: number): void {
        const batches = form.itineraryBatch

        if (!batches || !batches[index]) return

        batches.splice(index, 1)

        if (batches.length === 0) {
            form.itineraryBatch = undefined
            selectedBatchIndex.value = null
            selectedItineraryId.value = null
            batchTitle.value = ''
            openModal(false)
            return
        }

        if (selectedBatchIndex.value === index) {
            selectedBatchIndex.value = null
            selectedItineraryId.value = null
            batchTitle.value = ''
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

    function addItinerary(): void {
        if (!selectedBatch.value) return

        const itinerary = selectedBatch.value.itinerary

        const newItinerary: Itinerary = {
            _id: generateId(),
            day_no: itinerary.length + 1,
            title: '',
        }

        itinerary.push(newItinerary)

        selectedItineraryId.value = newItinerary._id
    }


    function deleteItinerary(id: string): void {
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

    // ==========================================
    // RETURN
    // ==========================================

    return {
        // Form
        form,
        getValidationError,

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
    }
}
