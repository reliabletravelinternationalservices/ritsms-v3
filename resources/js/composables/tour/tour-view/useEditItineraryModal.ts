import { ref } from 'vue'

export const useEditItineraryModal = () => {
    const showModal = ref(false)



    const saveItinerary = () => {
        // if (!form.value.length) return

        // if (form.value.some(day => !day.title.trim())) return

        // const itinerary: TourViewItinerary[] = form.value.map(day => ({
        //     id: day.id,
        //     day_no: day.day_no,
        //     title: day.title.trim(),
        //     activities: day.activities,
        // }))

        showModal.value = false
    }

    const openEditItineraryModal = () => {
        showModal.value = false
    }

    const closeEditItineraryModal = () => {
        showModal.value = false
    }

    return {
        showModal,
        openEditItineraryModal,
        saveItinerary,
        closeEditItineraryModal,
    }
}
