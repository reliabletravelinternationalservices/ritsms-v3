<script setup lang="ts" generic="T">
import { FlexRender } from '@tanstack/vue-table'
import type {
    Table,
    Header,
    Column,
    Cell,
} from '@tanstack/vue-table'

import type { DataTableMeta } from '@/types/datatable'

interface Props {
    table: Table<T>
    loading?: boolean

    tableClass?: string
    headerClass?: string
    headerRowClass?: string
    bodyClass?: string
    rowClass?: string
    cellClass?: string
    footerClass?: string
    emptyClass?: string

    hover?: boolean
}

withDefaults(defineProps<Props>(), {
    loading: false,
    hover: true,
})

defineSlots<{
    header?: (props: { table: Table<T> }) => any
    body?: (props: { table: Table<T> }) => any
    footer?: (props: { table: Table<T> }) => any
    empty?: (props: { table: Table<T> }) => any
    loading?: (props: { table: Table<T> }) => any

    'header-cell'?: (props: {
        header: Header<T, unknown>
        column: Column<T, unknown>
    }) => any

    cell?: (props: {
        cell: Cell<T, unknown>
        row: T
        column: Column<T, unknown>
    }) => any
}>()

const slots = defineSlots<{
    header?: (props: { table: Table<T> }) => any
    body?: (props: { table: Table<T> }) => any
    footer?: (props: { table: Table<T> }) => any
    empty?: (props: { table: Table<T> }) => any
    loading?: (props: { table: Table<T> }) => any

    'header-cell'?: (props: {
        header: Header<T, unknown>
        column: Column<T, unknown>
    }) => any

    cell?: (props: {
        cell: Cell<T, unknown>
        row: T
        column: Column<T, unknown>
    }) => any
}>()

function getColumnMeta(meta: unknown): DataTableMeta {
    return (meta ?? {}) as DataTableMeta
}
</script>

<template>
    <div class="w-full space-y-4">
        <!-- Header / Toolbar -->
        <div v-if="slots.header">
            <slot name="header" :table="table" />
        </div>

        <!-- Table -->
        <div class="relative overflow-x-auto">
            <table class="w-full text-sm" :class="tableClass">
                <thead :class="headerClass">
                    <tr v-for="group in table.getHeaderGroups()" :key="group.id" :class="headerRowClass">
                        <th v-for="header in group.headers" :key="header.id" :class="[
                            cellClass,
                            getColumnMeta(header.column.columnDef.meta).headerClass,
                        ]">
                            <slot name="header-cell" :header="header" :column="header.column">
                                <FlexRender v-if="!header.isPlaceholder" :render="header.column.columnDef.header"
                                    :props="header.getContext()" />
                            </slot>
                        </th>
                    </tr>
                </thead>

                <tbody :class="bodyClass">
                    <template v-if="table.getRowModel().rows.length">
                        <tr v-for="row in table.getRowModel().rows" :key="row.id" :class="[
                            rowClass,
                            hover && 'transition-colors hover:bg-muted/50',
                        ]">
                            <td v-for="cell in row.getVisibleCells()" :key="cell.id" :class="[
                                cellClass,
                                getColumnMeta(cell.column.columnDef.meta).cellClass,
                            ]">
                                <slot name="cell" :cell="cell" :row="row.original" :column="cell.column">
                                    <FlexRender :render="cell.column.columnDef.cell" :props="cell.getContext()" />
                                </slot>
                            </td>
                        </tr>
                    </template>

                    <tr v-else>
                        <td :colspan="table.getVisibleLeafColumns().length" :class="emptyClass">
                            <slot name="empty" :table="table">
                                No results found.
                            </slot>
                        </td>
                    </tr>
                </tbody>

                <tfoot v-if="slots.footer" :class="footerClass">
                    <slot name="footer" :table="table" />
                </tfoot>
            </table>

            <!-- Loading Overlay -->
            <div v-if="loading"
                class="absolute inset-0 z-10 flex items-center justify-center bg-background/60 backdrop-blur-[1px]">
                <slot name="loading" :table="table">
                    <div class="flex items-center gap-2 text-sm text-muted-foreground">
                        <span class="size-4 animate-spin rounded-full border-2 border-current border-r-transparent" />
                        Loading...
                    </div>
                </slot>
            </div>
        </div>

        <!-- Body / Pagination -->
        <div v-if="slots.body">
            <slot name="body" :table="table" />
        </div>
    </div>
</template>
