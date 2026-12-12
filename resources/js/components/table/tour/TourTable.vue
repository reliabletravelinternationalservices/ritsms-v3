<script setup lang="ts">
import Table from '@/components/Table.vue'
import { ColumnDef } from '@tanstack/vue-table'
import { h } from 'vue'
import { router } from '@inertiajs/vue3';
import { TourTableData } from '@/types/tour';
import TourCell from './cells/TourCell.vue';
import DestinationCell from './cells/DestinationCell.vue';
import CategoryCell from './cells/CategoryCell.vue';
import StateCell from './cells/StateCell.vue';
import VisibilityCell from './cells/VisibilityCell.vue';
import MenuCell from './cells/MenuCell.vue';

withDefaults(defineProps<{
    loading?: boolean,
    tours: TourTableData[]
}>(), {
    loading: false
})


const columns: ColumnDef<TourTableData, unknown>[] = [

    {
        id: 'code',
        header: 'TOUR',

        cell: ({ row }) => {
            const tour = row.original;
            return h(TourCell,
                {
                    code: tour.code,
                    name: tour.name,
                    thumbnail: tour.thumbnail,
                    onClick: () => router.visit(route('admin.tours.view.index', { tour: tour.id }))
                }
            )
        },
    },

    {
        accessorKey: 'destination',
        header: 'DESTINATION',

        cell: ({ }) => {
            return h(DestinationCell)
        },
    },

    {
        accessorKey: 'category',
        header: 'CATEGORY',

        cell: ({ row }) => {
            return h(CategoryCell, {
                category: row.original.category
            })
        },
    },

    {
        accessorKey: 'state',
        header: 'STATE',

        cell: ({ row }) => {
            return h(StateCell, {
                state: row.original.state
            })
        },
    },

    {
        accessorKey: 'visibility',
        header: 'Visibility',

        cell: ({ row }) => {
            return h(VisibilityCell, {
                visibility: row.original.visibility
            })
        },
    },

    {
        id: 'actions',
        header: () => null,
        enableSorting: false,
        enableHiding: false,
        cell: ({ row }) => {
            const id = row.original.id;
            return h(MenuCell, {
                onEdit: () => router.get(route('admin.tours.edit.index', { tour: id })),
                onArchive: () => { },
            })
        },
    },

]



</script>

<template>
    <div class="bg-white p-4 border border-border rounded-md flex flex-col gap-4">
        <!-- FILTERS -->
        <slot name="filters" />

        <div class="p-2">
            <Table :columns="columns" :data="tours" :loading="loading" class="w-full text-foreground" />
        </div>

        <slot name="pagination" />
    </div>

</template>