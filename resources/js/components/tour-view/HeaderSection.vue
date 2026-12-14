<script setup lang="ts">
import { computed } from 'vue'
import { Archive, Edit, Eye, FilePen, Globe, GlobeLock } from '@lucide/vue'
import { Button } from '../ui/button'
import { TourViewStatus } from '@/types/tour'
import { useTourViewStatus } from '@/composables/tour/tour-view/useTourViewStatus'

const props = defineProps<{
    status: TourViewStatus
}>()

const emit = defineEmits<{
    openStatusModal: [status: TourViewStatus]
}>()

const {
    statusType,
    statusConfig,
} = useTourViewStatus(computed(() => props.status))
</script>

<template>
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-xl font-bold tracking-tight md:text-2xl">
                Tour Details
            </h1>
            <p class="text-sm text-muted-foreground">
                Manage and review tour information.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <Button variant="outline" size="sm" class="gap-2">
                <Eye class="size-4" />
                Preview
            </Button>

            <Button variant="outline" size="sm" class="gap-2">
                <Edit class="size-4" />
                Edit Tour
            </Button>

            <Button variant="outline" size="sm"
                class="gap-2 border-orange-200 text-orange-600 hover:bg-orange-50 hover:text-orange-700 dark:border-orange-900 dark:hover:bg-orange-950/30">
                <Archive class="size-4" />
                Archive
            </Button>

            <Button variant="outline" size="sm" :class="statusConfig.color"
                @click="emit('openStatusModal', props.status)">
                <FilePen v-if="statusType === 'draft'" class="size-4" />
                <GlobeLock v-else-if="statusType === 'private'" class="size-4" />
                <Globe v-else class="size-4" />

                {{ statusConfig.label }}
            </Button>
        </div>
    </div>
</template>