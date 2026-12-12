
import { computed, ref, type Ref } from 'vue'
import type { TourViewData, TourViewStatus } from '@/types/tour'
import { router } from '@inertiajs/vue3'
import { toast } from 'vue-sonner'

interface StatusConfig {
    label: string
    color: string
}

export const useTourView = (tour: TourViewData | Ref<TourViewData>) => {
    const tourData = computed(() => {
        return 'value' in tour ? tour.value : tour
    })

    const statusType = ref<TourViewStatus>(tourData.value.status)

    // Modal visibility
    const showStatusModal = ref(false)
    const loadingUpdateStatus = ref(false)

    // Status configuration
    const statusConfig = computed<StatusConfig>(() => {
        const config: Record<TourViewStatus, StatusConfig> = {
            draft: {
                label: 'Draft',
                color: 'text-zinc-500 bg-zinc-100 border-zinc-400 hover:bg-zinc-200 hover:text-zinc-600',
            },
            public: {
                label: 'Public',
                color: 'text-green-500 bg-green-100 border-green-500 hover:bg-green-200 hover:text-green-600',
            },
            private: {
                label: 'Private',
                color: 'text-blue-500 bg-blue-100 border-blue-500 hover:bg-blue-200 hover:text-blue-600',
            },
        }

        return config[statusType.value]
    })

    // Open status modal
    const openStatusModal = () => {
        statusType.value = tourData.value.status
        showStatusModal.value = true
    }


  const updateStatus = (status: TourViewStatus) => {
        router.patch(
            route('admin.tours.status.update', {
                tour: tourData.value.id,
            }),
            { status },
            {
                onStart: () => {
                    loadingUpdateStatus.value = true
                },

                onSuccess: () => {
                    statusType.value = status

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
        tourData,
        statusType,
        statusConfig,
        showStatusModal,
        loadingUpdateStatus,
        openStatusModal,
        updateStatus,
    }
}
