
import { computed, toValue, type MaybeRefOrGetter } from 'vue'
import type { TourViewStatus } from '@/types/tour'

interface StatusConfig {
    label: string
    color: string
}

export const useTourViewStatus = (
    status: MaybeRefOrGetter<TourViewStatus>
) => {
    const statusType = computed(() => toValue(status))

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

    return {
        statusType,
        statusConfig,
    }
}
