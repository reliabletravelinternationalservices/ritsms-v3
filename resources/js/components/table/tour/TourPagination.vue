<script setup lang="ts">
import { computed } from 'vue'
import {
    ChevronsLeft,
    ChevronLeft,
    ChevronRight,
    ChevronsRight,
} from '@lucide/vue'

import { Button } from '@/components/ui/button'
import SelectMenu from '@/components/SelectMenu.vue'

interface Props {
    currentPage: number
    perPage: number
    total: number
}

const props = defineProps<Props>()

const emit = defineEmits<{
    'update:currentPage': [page: number]
    'update:perPage': [value: number]
}>()

const totalPages = computed(() =>
    Math.max(1, Math.ceil(props.total / props.perPage))
)

const startItem = computed(() =>
    props.total === 0 ? 0 : (props.currentPage - 1) * props.perPage + 1
)

const endItem = computed(() =>
    Math.min(props.currentPage * props.perPage, props.total)
)

const pageOptions = computed(() =>
    Array.from({ length: totalPages.value }, (_, index) => ({
        label: String(index + 1),
        value: String(index + 1),
    }))
)

const perPageOptions = [10, 20, 30, 50, 100].map(value => ({
    label: String(value),
    value: String(value),
}))

function goToPage(page: number) {
    emit('update:currentPage', Math.min(Math.max(page, 1), totalPages.value))
}

function changePerPage(value: string | null) {
    if (!value) return

    emit('update:perPage', Number(value))
    goToPage(1)
}
</script>

<template>
    <div class="flex flex-col gap-3 border-t border-border pt-4 sm:flex-row sm:items-center sm:justify-between">
        <!-- Page Information -->
        <div class="text-sm text-muted-foreground">
            Showing
            <span class="font-medium text-foreground">{{ startItem }}–{{ endItem }}</span>
            of
            <span class="font-medium text-foreground">{{ total }}</span>
            results
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 sm:justify-end">
            <!-- Per Page -->
            <div class="flex items-center gap-2">
                <span class="whitespace-nowrap text-sm text-muted-foreground">
                    Rows per page
                </span>

                <SelectMenu :model-value="String(perPage)" :options="perPageOptions" @update:model-value="changePerPage"
                    :enable-clear="false" class="text-muted-foreground" />
            </div>

            <!-- Page Navigation -->
            <div class="flex items-center gap-1">
                <Button variant="outline" size="icon" class="size-8 p-2 text-muted-foreground" title="First page"
                    :disabled="currentPage <= 1" @click="goToPage(1)">
                    <ChevronsLeft class="size-4" />
                </Button>

                <Button variant="outline" size="icon" class="size-8 p-2 text-muted-foreground" title="Previous page"
                    :disabled="currentPage <= 1" @click="goToPage(currentPage - 1)">
                    <ChevronLeft class="size-4" />
                </Button>

                <!-- Page Selector -->
                <SelectMenu :model-value="String(currentPage)" :options="pageOptions"
                    @update:model-value="value => value && goToPage(Number(value))" :enable-clear="false"
                    class="text-muted-foreground" />

                <span class="whitespace-nowrap text-sm text-muted-foreground">
                    of {{ totalPages }}
                </span>

                <Button variant="outline" size="icon" class="size-8 p-2 text-muted-foreground" title="Next page"
                    :disabled="currentPage >= totalPages" @click="goToPage(currentPage + 1)">
                    <ChevronRight class="size-4" />
                </Button>

                <Button variant="outline" size="icon" class="size-8 p-2 text-muted-foreground" title="Last page"
                    :disabled="currentPage >= totalPages" @click="goToPage(totalPages)">
                    <ChevronsRight class="size-4" />
                </Button>
            </div>
        </div>
    </div>
</template>
