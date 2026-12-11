<script setup lang="ts">
import { Pencil, Archive } from '@lucide/vue'

const emit = defineEmits<{
    edit: []
    archive: []
}>()
</script>

<template>
    <div class="flex items-center justify-end gap-1">
        <button type="button" title="Edit tour" aria-label="Edit tour"
            class="inline-flex size-8 items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-muted hover:text-foreground"
            @click="emit('edit')">
            <Pencil class="size-4" :stroke-width="1.8" />
        </button>

        <button type="button" title="Archive tour" aria-label="Archive tour"
            class="inline-flex size-8 items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-destructive/10 hover:text-destructive"
            @click="emit('archive')">
            <Archive class="size-4" :stroke-width="1.8" />
        </button>
    </div>
</template>
