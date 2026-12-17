<script setup lang="ts">
import FilePickerButton from '@/components/button/FilePickerButton.vue';
import { ImagePlus, Plus } from '@lucide/vue';

const emit = defineEmits<{
    change: [files: File[]]
}>()

</script>

<template>
    <div
        class="flex flex-col items-center justify-center rounded-xl border border-dashed bg-muted/20 px-5 py-14 text-center">
        <div class="mb-3 flex size-12 items-center justify-center rounded-xl bg-muted">
            <ImagePlus class="size-6 text-muted-foreground" />
        </div>

        <h3 class="text-sm font-semibold">
            No hotel images
        </h3>

        <p class="mt-1 max-w-xs text-xs text-muted-foreground">
            Add images to showcase the accommodations
            included in your tour package.
        </p>

        <div class="mt-2">
            <FilePickerButton type="button" size="sm" variant="outline" :accept="'image/*'" multiple
                @change="emit('change', $event)">
                <Plus class="size-4" />
                Upload Images
            </FilePickerButton>
        </div>
    </div>

</template>