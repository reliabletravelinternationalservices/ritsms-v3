<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3'

import DataCardWithIcon from '@/components/statistic/DataCardWithIcon.vue'
import AppLayout from '@/layouts/AppLayout.vue'
import TourTable from '@/components/table/tour/TourTable.vue'
import TourFilter from '@/components/table/tour/TourFilter.vue'
import TourPagination from '@/components/table/tour/TourPagination.vue'

import type { BreadcrumbItem } from '@/types'
import type { TourTableData } from '@/types/tour'
import type { Pagination } from '@/types/pagination'

import { useTourManagement } from '@/composables/tour/useTourManagement'
import StatisticSection from '@/components/tour-management/StatisticSection.vue'
import TableSection from '@/components/tour-management/TableSection.vue'
import MainBody from '@/components/tour-management/MainBody.vue'

interface Props {
    stats: {
        overallTotal?: number
        publishedTotal?: number
        privateTotal?: number
        draftTotal?: number
        archiveTotal?: number
    }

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
    destinationOptions: Array<{
        label: string
        value: string
    }>
}

const props = defineProps<Props>()

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Tour Management',
        href: route('admin.tours.index'),
    },
]

const {
    state,
    loading,
    handleFilter,
} = useTourManagement(props)
</script>


<template>

    <Head title="Tour Management" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <MainBody>
            <StatisticSection>
                <DataCardWithIcon v-if="stats.overallTotal !== undefined" icon-background="bg-yellow-500"
                    icon-color="text-white" icon="lucide:map-pinned" title="Tours" :value="stats.overallTotal"
                    :with-button="false" />

                <DataCardWithIcon v-if="stats.publishedTotal !== undefined" icon-background="bg-green-500"
                    icon-color="text-white" icon="lucide:globe-check" title="Published" :value="stats.publishedTotal"
                    :with-button="false" />

                <DataCardWithIcon v-if="stats.privateTotal !== undefined" icon-background="bg-blue-500"
                    icon-color="text-white" icon="lucide:globe-lock" title="Private" :value="stats.privateTotal"
                    :with-button="false" />

                <DataCardWithIcon v-if="stats.draftTotal !== undefined" icon-background="bg-zinc-500"
                    icon-color="text-white" icon="lucide:edit" title="Draft" :value="stats.draftTotal"
                    :with-button="false" />

                <DataCardWithIcon v-if="stats.archiveTotal !== undefined" icon-background="bg-red-500"
                    icon-color="text-white" icon="lucide:trash" title="Trash" :value="stats.archiveTotal"
                    :with-button="false" />
            </StatisticSection>

            <TableSection>
                <TourTable :tours="tours.data" :loading="loading">
                    <template #filters>
                        <TourFilter :search="state.search" :filters="state.filters" @filter="handleFilter"
                            @create="router.visit(route('admin.tours.create.index'))"
                            :destination-options="destinationOptions" />
                    </template>

                    <template #pagination>
                        <TourPagination v-model:current-page="state.currentPage" v-model:per-page="state.perPage"
                            :total="tours.total" />
                    </template>
                </TourTable>
            </TableSection>
        </MainBody>
    </AppLayout>
</template>