
import { ref } from 'vue'
import type { TourViewStatus } from '@/types/tour'
import { router } from '@inertiajs/vue3'
import { toast } from 'vue-sonner'


export const useTourStatusModal = () => {

    // Modal visibility
    const showStatusModal = ref(false)
    const loadingUpdateStatus = ref(false)
    const currentStatus = ref<TourViewStatus>('draft');

    // Open status modal
    const openStatusModal = (status: TourViewStatus) => {
        currentStatus.value = status
        showStatusModal.value = true
    }


  const updateStatus = (id:number, status: TourViewStatus) => {
        router.patch(
            route('admin.tours.status.update', {
                tour: id,
            }),
            { status },
            {
                onStart: () => {
                    loadingUpdateStatus.value = true
                },

                onSuccess: () => {
                    currentStatus.value = status

                    toast.success(
                        `This tour is now ${status}.`
                    )
                },

                onError: (errors) => {
                    toast.error('Failed to update tour status.')
                    console.error('Failed to update tour status:', errors)
                },

                onFinish: () => {
                    loadingUpdateStatus.value = false
                },
            },
        )
    }

    return {
        currentStatus,
        showStatusModal,
        loadingUpdateStatus,
        openStatusModal,
        updateStatus,
    }
}
