<script setup lang="ts">
defineProps<{ maxUpload: number }>()
</script>

<template>
    <div class="flex items-center justify-between gap-2 border-t pt-3">
        <p class="text-[11px] text-muted-foreground">
            Drag to reorder · Up to {{ maxUpload }} images · WebP optimized
        </p>
    </div>
</template>