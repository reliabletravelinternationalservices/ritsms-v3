<script setup lang="ts">
import SearchInput from '@/components/SearchInput.vue'
import { useDestinationForm } from '@/composables/tour/useDestinationForm'
import { Check, Delete, LoaderCircle } from '@lucide/vue'

interface Props {
    loading?: boolean
}

defineProps<Props>()

const {
    form,
    destinations,
    fetching,
    isSelected,
    toggleDestination,
    removeDestination,
    clearSelectedDestinations,
    search,
} = useDestinationForm()
</script>


<template>
    <div class="space-y-12">
        <div class="space-y-4">

            <!-- HEADER -->
            <div class="flex w-full items-center border-b-2 border-foreground py-2 text-md font-bold uppercase">
                <span>Destinations</span>
            </div>

            <div class="w-full space-y-4 rounded-md bg-zinc-100 p-4">

                <!-- Selected destinations -->
                <div v-if="form.destinations.length" class="flex flex-wrap gap-2">
                    <div v-for="destination in form.destinations" :key="destination.id"
                        class="flex items-center gap-2 rounded-md bg-yellow-500 p-2">
                        <span class="font-roboto text-sm">
                            {{ destination.name }}
                        </span>

                        <button type="button" @click="removeDestination(destination.id)" class="hover:text-red-700">
                            <Delete class="size-4" />
                        </button>
                    </div>
                </div>

                <!-- Search -->
                <div class="w-full">
                    <SearchInput placeholder="Search destinations..." @update:model-value="search" />
                </div>

                <!-- Loading indicator -->
                <div v-if="fetching" class="flex items-center justify-center gap-2 rounded-md border bg-white p-6">
                    <LoaderCircle class="size-4 animate-spin text-yellow-600" />

                    <span class="text-sm text-muted-foreground">
                        Fetching destinations...
                    </span>
                </div>

                <!-- Fetched destinations -->
                <div v-else-if="destinations.length"
                    class="max-h-56 divide-y divide-zinc-100 overflow-y-auto rounded-md border bg-white">
                    <label v-for="destination in destinations" :key="destination.id"
                        class="flex cursor-pointer items-center gap-3 p-3 transition-colors hover:bg-zinc-50">
                        <input type="checkbox" :checked="isSelected(destination.id)"
                            @change="toggleDestination(destination)" class="size-4 rounded accent-yellow-500" />

                        <span class="flex-1 text-sm font-medium text-zinc-700">
                            {{ destination.name }}
                        </span>

                        <Check v-if="isSelected(destination.id)" class="size-4 text-yellow-600" />
                    </label>
                </div>

                <!-- Empty state -->
                <div v-else class="rounded-md border border-dashed border-zinc-300 bg-white p-6 text-center">
                    <p class="text-sm text-muted-foreground">
                        Search for destinations to display results.
                    </p>
                </div>

                <!-- Selected count -->
                <div v-if="form.destinations.length" class="flex justify-between text-xs text-muted-foreground">
                    <span>
                        {{ form.destinations.length }} destinations selected
                    </span>

                    <button type="button" @click="clearSelectedDestinations"
                        class="font-medium text-red-500 hover:text-red-600">
                        Clear all
                    </button>
                </div>

            </div>
        </div>



    </div>
</template>
