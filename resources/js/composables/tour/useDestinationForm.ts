
import { useTourFormProvider } from '@/provider/form/tour/tour-form-provider'
import { destinationService } from '@/services/destinationService'
import { Destination2 } from '@/types/destination'
import { SelectedDestination } from '@/types/form/tour'
import { ref } from 'vue'


export const useDestinationForm = () => {
    const { form, getValidationError } = useTourFormProvider()

    const destinations = ref<Destination2[]>([])
    const fetching = ref(false)

    // Request management
    let searchTimeout: ReturnType<typeof setTimeout> | undefined
    let abortController: AbortController | null = null

    // Check selected destination
    const isSelected = (id: number) =>
        form.destinations.some(item => item.id === id)


    const convertDestToSelected = (destination: Destination2):SelectedDestination =>
    {
        return {
            id: destination.id,
            name: destination.name,
            parent_id: destination.parent_id
        }
    }

    // Select / deselect destination
    const toggleDestination = (destination: Destination2) => {

        const dest = convertDestToSelected(destination)

        if (isSelected(destination.id)) {
            form.destinations = form.destinations.filter(
                item => item.id !== dest.id,
            )
            return
        }

        form.destinations.push(dest)
    }


    // Remove selected destination
    const removeDestination = (id: number) => {
        form.destinations = form.destinations.filter(
            item => item.id !== id,
        )
    }

    // Clear all selected destinations
    const clearSelectedDestinations = () => {
        form.destinations = []
    }


    // Fetch destinations
    const fetchDestinations = async (keyword: string) => {
        // Abort previous request
        abortController?.abort()

        const controller = new AbortController()
        abortController = controller

        fetching.value = true

        try {
            const result = await destinationService.searchDestinations(
                { search: keyword },
                controller.signal,
            )

            // Ignore aborted requests
            if (controller.signal.aborted) return

            destinations.value = result.data ?? []
        } catch (error: any) {
            // Ignore intentional cancellations
            if (
                controller.signal.aborted ||
                error?.code === 'ERR_CANCELED' ||
                error?.name === 'AbortError'
            ) {
                return
            }

            console.error('Failed to fetch destinations:', error)

            destinations.value = []
        } finally {
            // Only update loading state for the latest request
            if (abortController === controller) {
                fetching.value = false
                abortController = null
            }
        }
    }

    const search = (value?: string) => {
        const keyword = value?.trim() ?? ''

        // Cancel pending debounce
        if (searchTimeout) {
            clearTimeout(searchTimeout)
            searchTimeout = undefined
        }

        // Abort previous HTTP request
        abortController?.abort()
        abortController = null

        fetching.value = false

        // Clear results immediately when search is empty
        if (!keyword) {
            destinations.value = []
            return
        }

        // Debounce API request
        searchTimeout = setTimeout(() => {
            searchTimeout = undefined
            fetchDestinations(keyword)
        }, 400)
    }

    // ==========================================
    // RETURN
    // ==========================================

    return {
        // Form
        form,
        getValidationError,
        
        destinations,
        fetching,
        searchTimeout,
        abortController,

        isSelected,
        toggleDestination,
        removeDestination,
        clearSelectedDestinations,
        fetchDestinations,
        search,
    }
}
