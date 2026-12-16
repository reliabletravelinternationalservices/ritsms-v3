<script setup lang="ts">
import { ImagePlus } from '@lucide/vue';
</script>

<template>
    <div class="flex flex-col items-center justify-center rounded-lg border border-dashed py-10 text-center">
        <ImagePlus class="mb-2 size-8 text-muted-foreground/60" />
        <p class="text-sm font-medium">No gallery images</p>
        <p class="mt-1 text-xs text-muted-foreground">
            Add images to showcase this tour.
        </p>
    </div>
</template>