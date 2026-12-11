
import { computed, ref, toValue, watch, type MaybeRefOrGetter } from 'vue'

import {
    getCoreRowModel,
    useVueTable,
    type SortingState,
    type VisibilityState,
    type Updater,
} from '@tanstack/vue-table'
import { DataTableColumn } from '@/types/datatable'

interface Options<T, F> {
    data: MaybeRefOrGetter<T[]>
    columns: MaybeRefOrGetter<DataTableColumn<T>[]>

    // Server-returned state
    filters?: MaybeRefOrGetter<F>
    initialSorting?: MaybeRefOrGetter<SortingState>

    // UI state
    loading?: MaybeRefOrGetter<boolean>
    initialVisibility?: VisibilityState
}

export function useDataTable<
    T,
    F = Record<string, unknown>,
>(options: Options<T, F>) {
    const sorting = ref<SortingState>(
        toValue(options.initialSorting ?? []),
    )

    const columnVisibility = ref<VisibilityState>(
        options.initialVisibility ?? {},
    )

    const loading = computed(() => toValue(options.loading ?? false))

    const filters = computed(() => toValue(options.filters as MaybeRefOrGetter<F>))

    // Sync sorting when Inertia returns updated props.
    watch(
        () => toValue(options.initialSorting ?? []),
        (value) => {
            sorting.value = value
        },
    )

    const table = useVueTable({
        get data() {
            return toValue(options.data)
        },

        get columns() {
            return toValue(options.columns)
        },

        getCoreRowModel: getCoreRowModel(),

        // Laravel handles sorting, filtering and pagination.
        manualSorting: true,
        manualFiltering: true,
        manualPagination: true,

        enableSorting: true,
        enableHiding: true,

        state: {
            get sorting() {
                return sorting.value
            },

            get columnVisibility() {
                return columnVisibility.value
            },
        },

        onSortingChange: (updater: Updater<SortingState>) => {
            sorting.value =
                typeof updater === 'function'
                    ? updater(sorting.value)
                    : updater
        },

        onColumnVisibilityChange: (
            updater: Updater<VisibilityState>,
        ) => {
            columnVisibility.value =
                typeof updater === 'function'
                    ? updater(columnVisibility.value)
                    : updater
        },
    })

    const rows = computed(() => table.getRowModel().rows)

    return {
        table,
        rows,
        sorting,
        columnVisibility,
        filters,
        loading,
    }
}
