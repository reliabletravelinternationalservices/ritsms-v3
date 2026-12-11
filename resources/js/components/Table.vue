<script setup lang="ts" generic="TData">
import {
    FlexRender,
    getCoreRowModel,
    useVueTable,
    type ColumnDef,
} from '@tanstack/vue-table'

interface Props {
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
                    <template v-if="table.getRowModel().rows.length > 0">
                        <tr v-for="row in table.getRowModel().rows" :key="row.id" class="hover:bg-muted/50">
                            <td v-for="cell in row.getVisibleCells()" :key="cell.id" class="border-b px-4 py-3 text-sm">
                                <FlexRender :render="cell.column.columnDef.cell" :props="cell.getContext()" />
                            </td>
                        </tr>
                    </template>

                    <!-- Empty -->
                    <tr v-else>
                        <td :colspan="columns.length" class="px-4 py-8 text-center text-sm text-muted-foreground">
                            No data found.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</template>