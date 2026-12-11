import type { ColumnDef } from '@tanstack/vue-table'

export interface DataTableMeta {
    headerClass?: string
    cellClass?: string
}

export type DataTableColumn<T> = ColumnDef<T, unknown> & {
    meta?: DataTableMeta
}