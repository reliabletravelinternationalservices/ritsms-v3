<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import type { BreadcrumbItem } from '@/types'
import { Head } from '@inertiajs/vue3'

import type { TourViewData } from '@/types/tour'
import { truncateText } from '@/lib/utils'

import { Button } from '@/components/ui/button'
import { Archive, Edit, Eye, FilePen, Globe, GlobeLock } from '@lucide/vue'

import StatusModal from '@/components/tour-view/modal/StatusModal.vue'

import { useTourView } from '@/composables/tour/useTourView'
import AppImage from '@/components/AppImage.vue'

interface Props {
    tour: TourViewData
}

const props = defineProps<Props>()

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Tour Management',
        href: route('admin.tours.index'),
    },
    {
        title: truncateText(props.tour.name),
        href: route('admin.tours.view.index', { tour: props.tour.id }),
    },
]

const {
    statusType,
    statusConfig,
    showStatusModal,
    loadingUpdateStatus,
    openStatusModal,
    updateStatus,
} = useTourView(props.tour)

</script>


<template>

    <Head :title="tour.name" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="w-full p-4 flex items-center justify-end">
            <!-- CONTROLS -->
            <div class="flex gap-2">
                <Button variant="outline" title="Tour Preview" class="text-zinc-500">
                    <Eye />
                </Button>
                <Button variant="outline" title="Edit Tour" class="text-zinc-500">
                    <Edit />
                </Button>
                <Button variant="outline" title="Move to Archive"
                    class="text-orange-500 bg-orange-200 border-orange-500 hover:text-orange-600 hover:bg-orange-300">
                    <Archive />
                </Button>

                <Button variant="outline" :title="statusConfig.label" :class="statusConfig.color"
                    class="flex items-center" @click="openStatusModal">
                    <FilePen v-if="statusType === 'draft'" />
                    <GlobeLock v-else-if="statusType === 'private'" />
                    <Globe v-else />
                    <span class="font-semibold uppercase">
                        {{ statusConfig.label }}
                    </span>
                </Button>
            </div>
        </div>

        <div class="text-foreground p-4">
            <div>
                <div class="flex items-start">
                    <div class="bg-red-200 w-80 h-52 border border-zinc-400 rounded-md">
                        <AppImage :src="tour.thumbnail?.url"
                            :alt="tour.thumbnail?.alt_text || tour.thumbnail?.file_name"
                            class="w-full h-full rounded-md" />
                    </div>
                    <div>

                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
    <StatusModal v-model:open="showStatusModal" :status="statusType" :loading="loadingUpdateStatus"
        @save="updateStatus" />
</template>
