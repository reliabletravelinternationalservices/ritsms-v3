<script setup lang="ts">
import AppModal from '@/components/AppModal.vue';
import SelectMenu from '@/components/SelectMenu.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { TourViewStatus } from '@/types/tour';
import { ref, watch } from 'vue'

interface Props {
    loading?: boolean
    status: TourViewStatus
}

const props = withDefaults(defineProps<Props>(), {
    loading: false
})

const emit = defineEmits<{
    save: [status: TourViewStatus]
}>()

// Modal visibility model
const showStatusModal = defineModel<boolean>('open', {
    default: false,
})

// Selected status
const statusType = ref<TourViewStatus>(props.status)

// Status options
const statusOptions = [
    { label: 'Draft', value: 'draft' },
    { label: 'Public', value: 'public' },
    { label: 'Private', value: 'private' },
]

// Status descriptions
const statusDetails: Record<TourViewStatus, { title: string; description: string }> = {
    public: {
        title: 'Public Tour',
        description:
            'This tour will be visible on the client-facing website. Visitors can browse and view all available tour details.',
    },
    private: {
        title: 'Private Tour',
        description:
            'This tour will not appear in public listings. Only clients with the direct tour link can access and view its details.',
    },
    draft: {
        title: 'Draft Tour',
        description:
            'This tour is still a work in progress. It will not be accessible to clients on the website until you publish it. You can continue editing and publish it when ready.',
    },
}

// Sync status when modal opens or prop changes
watch(
    () => [showStatusModal.value, props.status] as const,
    ([isOpen, status]) => {
        if (isOpen) {
            statusType.value = status
        }
    },
)

// Save changes
function saveChanges() {
    if (statusType.value === props.status) return

    emit('save', statusType.value)
    showStatusModal.value = false
}

// Cancel changes
function cancelChanges() {
    statusType.value = props.status
    showStatusModal.value = false
}
</script>

<template>
    <AppModal v-model:open="showStatusModal" width="small" hide-header dismissible>
        <div class="space-y-5">
            <!-- Title -->
            <div class="space-y-1">
                <h2 class="text-base font-semibold">
                    Change Tour Status
                </h2>

                <p class="text-sm text-muted-foreground">
                    Choose how this tour will be accessible to clients.
                </p>
            </div>

            <!-- Status Select -->
            <div class="space-y-2">
                <Label>Status</Label>
                <SelectMenu v-model="statusType" :options="statusOptions" :enable-clear="false" class="overflow-auto" />
            </div>

            <!-- Status Information -->
            <div class="rounded-lg border border-border bg-muted/30 p-3">
                <div class="space-y-1">
                    <h3 class="text-sm font-semibold">
                        {{ statusDetails[statusType].title }}
                    </h3>

                    <p class="text-sm leading-relaxed text-muted-foreground">
                        {{ statusDetails[statusType].description }}
                    </p>
                </div>
            </div>

            <!-- Footer -->
            <div class="flex justify-end gap-2">
                <Button :disabled="loading" type="button" variant="outline" @click="cancelChanges">
                    Cancel
                </Button>

                <Button type="button" :disabled="statusType === props.status || loading" @click="saveChanges">
                    Save Changes
                </Button>
            </div>
        </div>
    </AppModal>
</template>
