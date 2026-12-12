
import { reactive, watch, nextTick, ref } from 'vue'
import { router } from '@inertiajs/vue3'

import type { TourFilters } from '@/components/table/tour/TourFilter.vue'
import type { TourTableData } from '@/types/tour'
import type { Pagination } from '@/types/pagination'

interface TourManagementProps {
    tours: Pagination<TourTableData>
    filters: {
        search?: string
        page?: number
        perPage?: number
        destination?: string
        category?: string
        state?: string
        visibility?: string
    }
}

export const useTourManagement = (props: TourManagementProps) => {
    const state = reactive({
        search: props.filters.search ?? '',

        filters: {
            destination: props.filters.destination ?? '',
            category: props.filters.category ?? '',
            state: props.filters.state ?? '',
            visibility: props.filters.visibility ?? '',
        } as TourFilters,

        currentPage: Number(props.filters.page ?? props.tours.current_page ?? 1),
        perPage: Number(props.filters.perPage ?? props.tours.per_page ?? 10),
    })

    const loading = ref(false);

    let syncing = false

    /**
     * Apply search, filters, and pagination to URL.
     */
    function applyFilters() {
        const params = {
            search: state.search.trim() || undefined,

            destination: state.filters.destination || undefined,
            category: state.filters.category || undefined,
            state: state.filters.state || undefined,
            visibility: state.filters.visibility || undefined,

            page: state.currentPage > 1 ? state.currentPage : undefined,
            perPage: state.perPage !== 10 ? state.perPage : undefined,
        }

        router.get(
            route('admin.tours.index'),
            params,
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,

                onStart: () => {
                    loading.value = true
                },

                onFinish: () => {
                    loading.value = false
                },
            },
        )
    }

    /**
     * Handle search and filter changes from TourFilter.
     */
    function handleFilter(filters: TourFilters, search?: string) {
        state.filters = { ...filters }

        if (search !== undefined) {
            state.search = search
        }

        state.currentPage = 1
    }

    /**
     * Watch search, filters, and pagination.
     */
    watch(
        () => [
            state.search,
            state.filters.destination,
            state.filters.category,
            state.filters.state,
            state.filters.visibility,
            state.currentPage,
            state.perPage,
        ],
        () => {
            if (!syncing) {
                applyFilters()
            }
        },
    )

    /**
     * Synchronize local state with Inertia props.
     */
    watch(
        () => props.filters,
        async (filters) => {
            syncing = true

            state.search = filters.search ?? ''

            state.filters = {
                destination: filters.destination ?? '',
                category: filters.category ?? '',
                state: filters.state ?? '',
                visibility: filters.visibility ?? '',
            }

            state.currentPage = Number(filters.page ?? 1)
            state.perPage = Number(filters.perPage ?? 10)

            await nextTick()

            syncing = false
        },
        { deep: true },
    )

    return {
        state,
        loading,
        handleFilter,
        applyFilters,
    }
}
