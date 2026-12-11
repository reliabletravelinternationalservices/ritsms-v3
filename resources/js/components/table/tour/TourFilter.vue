<script setup lang="ts">
import { computed, reactive, ref, watch } from 'vue'
import { Search, Filter, FilterX, RotateCcw } from '@lucide/vue'

import { Input } from '@/components/ui/input'
import { Button } from '@/components/ui/button'
import SelectMenu from '@/components/SelectMenu.vue'
import ButtonIcon from '@/components/ButtonIcon.vue'

export interface TourFilters {
    destination?: string
    category?: string
    state?: string
    visibility?: string
}

interface Props {
    search?: string
    filters: TourFilters
    destinationOptions: Array<{
        label: string
        value: string
    }>
}

const props = defineProps<Props>()

const emit = defineEmits<{
    filter: [filters: TourFilters, search?: string]
    create: []
}>()

const searchQuery = ref(props.search ?? '')

const filterData = reactive<TourFilters>({
    destination: props.filters.destination,
    category: props.filters.category,
    state: props.filters.state,
    visibility: props.filters.visibility,
})

const showFilters = ref(false)

// Options
const categoryOptions = [
    { label: 'Outbound', value: 'outbound' },
    { label: 'Inbound', value: 'inbound' },
    { label: 'Domestic', value: 'domestic' },
]

const stateOptions = [
    { label: 'Draft', value: 'draft' },
    { label: 'Published', value: 'published' },
    { label: 'Archived', value: 'archived' },
]

const visibilityOptions = [
    { label: 'Public', value: 'public' },
    { label: 'Private', value: 'private' },
]

// Computed
const hasActiveFilters = computed(() =>
    Object.values(filterData).some(value => !!value)
)

const hasActiveSearch = computed(() =>
    !!searchQuery.value.trim()
)

const canClear = computed(() =>
    hasActiveFilters.value || hasActiveSearch.value
)

// Actions
function requestFilter(filters: TourFilters, search?: string) {
    emit('filter', filters, search)
}

function clearFilters() {
    Object.assign(filterData, {
        destination: undefined,
        category: undefined,
        state: undefined,
        visibility: undefined,
    })

    requestFilter(filterData, searchQuery.value)

}

function clearAll() {
    const hadFilters = hasActiveFilters.value

    clearFilters()
    searchQuery.value = ''

    if (!hadFilters) {
        requestFilter(filterData, '')
    }
}

function toggleFilter() {
    showFilters.value = !showFilters.value
}

// Watch
watch(
    () => props.search,
    (search) => {
        searchQuery.value = search ?? ''
    },
)

watch(
    () => props.filters,
    (filters) => {
        Object.assign(filterData, {
            destination: filters.destination,
            category: filters.category,
            state: filters.state,
            visibility: filters.visibility,
        })
    },
    { deep: true },
)

watch(
    () => [
        { ...filterData }
    ] as const,
    ([filters]) => {
        requestFilter(filters, searchQuery.value)
    },
)
</script>

<template>
    <div class="w-full space-y-2">
        <!-- Toolbar -->
        <div class="flex w-full items-center justify-between gap-2">
            <div class="flex min-w-0 items-center gap-2">
                <!-- Search -->
                <form class="flex min-w-0 items-center gap-1" @submit.prevent="requestFilter(filterData, searchQuery)">
                    <Input v-model="searchQuery" class="min-w-0 text-sm text-foreground"
                        placeholder="Search name or code..." />

                    <Button type="submit" variant="outline" title="Search">
                        <Search class="size-4 text-muted-foreground" />
                    </Button>
                </form>

                <!-- Toggle Filters -->
                <Button type="button" variant="ghost" :title="showFilters ? 'Hide Filters' : 'Show Filters'"
                    @click="toggleFilter">
                    <Filter v-if="!showFilters" class="size-4 text-muted-foreground" />

                    <FilterX v-else class="size-4 text-red-500" />
                </Button>

                <!-- Clear All -->
                <Button v-if="canClear" type="button" variant="ghost" title="Clear all filters and search"
                    @click="clearAll">
                    <RotateCcw class="size-4 text-red-500" />
                    <span class="text-xs text-red-500">Clear</span>
                </Button>
            </div>

            <!-- Create Tour -->
            <ButtonIcon label="Create Tour" class="shrink-0 bg-yellow-500 hover:bg-yellow-600"
                @click="emit('create')" />
        </div>

        <!-- Filters -->
        <div v-if="showFilters" class="flex gap-2">
            <SelectMenu v-model="filterData.destination" placeholder="Destination" :options="props.destinationOptions"
                class="text-muted-foreground" />

            <SelectMenu v-model="filterData.category" placeholder="Category" :options="categoryOptions"
                class="text-muted-foreground" />

            <SelectMenu v-model="filterData.state" placeholder="State" :options="stateOptions"
                class="text-muted-foreground" />

            <SelectMenu v-model="filterData.visibility" placeholder="Visibility" :options="visibilityOptions"
                class="text-muted-foreground" />
        </div>
    </div>
</template>
