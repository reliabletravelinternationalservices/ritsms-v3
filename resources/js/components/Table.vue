<script setup lang="ts" generic="TData">
import { SearchX } from '@lucide/vue';
import {
    FlexRender,
    getCoreRowModel,
    useVueTable,
    type ColumnDef,
} from '@tanstack/vue-table'

interface Props {
    loading: boolean
    columns: ColumnDef<TData, unknown>[]
    data: TData[]
}

const props = defineProps<Props>()

const table = useVueTable({
    get data() {
        return props.data
    },

    get columns() {
        return props.columns
    },

    getCoreRowModel: getCoreRowModel(),
})
</script>

<template>
    <div class="w-full">
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full table-auto">
                <!-- Header -->
                <thead>
                    <tr v-for="headerGroup in table.getHeaderGroups()" :key="headerGroup.id">
                        <th v-for="header in headerGroup.headers" :key="header.id"
                            class="border-b px-4 py-3 text-left text-sm font-semibold">
                            <FlexRender v-if="!header.isPlaceholder" :render="header.column.columnDef.header"
                                :props="header.getContext()" />
                        </th>
                    </tr>
                </thead>

                <!-- Body -->
                <tbody>
                    <!-- Loading Skeleton -->
                    <template v-if="loading">
                        <tr v-for="row in 5" :key="`skeleton-${row}`">
                            <td v-for="column in table.getVisibleLeafColumns()" :key="column.id"
                                class="border-b px-4 py-4">
                                <div class="h-4 animate-pulse rounded-md bg-muted"
                                    :class="column.getIndex() === 0 ? 'w-20' : 'w-24'" />
                            </td>
                        </tr>
                    </template>

                    <!-- Table Data -->
                    <template v-else-if="table.getRowModel().rows.length > 0">
                        <tr v-for="row in table.getRowModel().rows" :key="row.id"
                            class="transition-colors hover:bg-muted/50">
                            <td v-for="cell in row.getVisibleCells()" :key="cell.id" class="border-b px-4 py-3 text-sm">
                                <FlexRender :render="cell.column.columnDef.cell" :props="cell.getContext()" />
                            </td>
                        </tr>
                    </template>

                    <!-- Empty State -->
                    <tr v-else>
                        <td :colspan="table.getVisibleLeafColumns().length" class="px-4 py-16">
                            <div class="flex flex-col items-center justify-center text-center">
                                <div
                                    class="mb-4 flex size-12 items-center justify-center rounded-xl border bg-muted/50">
                                    <SearchX class="size-6 text-muted-foreground" />
                                </div>

                                <h3 class="text-sm font-semibold text-foreground">
                                    No results found
                                </h3>

                                <p class="mt-1 max-w-xs text-sm text-muted-foreground">
                                    We couldn't find any records matching your criteria.
                                    Try adjusting your filters or search keywords.
                                </p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</template>