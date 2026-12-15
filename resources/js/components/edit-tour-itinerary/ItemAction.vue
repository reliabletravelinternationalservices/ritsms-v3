<script setup lang="ts">
import {
    ChevronDown,
    ChevronUp,
    Trash2,
} from '@lucide/vue'

import { Button } from '@/components/ui/button'

withDefaults(defineProps<{
    itemCount: number
    loading?: boolean
    index: number
}>(), {
    loading: false,
})

const emit = defineEmits<{
    moveDay: [index: number, step: 1 | -1]
    removeDay: [index: number]
}>()
</script>

<template>
    <div class="flex shrink-0 items-center gap-0.5">

        <!-- Move Up -->
        <Button type="button" variant="ghost" size="icon" class="size-8 text-muted-foreground hover:text-foreground"
            :disabled="loading || index === 0" title="Move day up" aria-label="Move day up"
            @click="emit('moveDay', index, -1)">
            <ChevronUp class="size-4" />
        </Button>

        <!-- Move Down -->
        <Button type="button" variant="ghost" size="icon" class="size-8 text-muted-foreground hover:text-foreground"
            :disabled="loading || index === itemCount - 1" title="Move day down" aria-label="Move day down"
            @click="emit('moveDay', index, 1)">
            <ChevronDown class="size-4" />
        </Button>

        <!-- Remove -->
        <Button type="button" variant="ghost" size="icon"
            class="size-8 text-muted-foreground hover:bg-destructive/10 hover:text-destructive" :disabled="loading"
            title="Remove day" aria-label="Remove day" @click="emit('removeDay', index)">
            <Trash2 class="size-4" />
        </Button>

    </div>
</template>
