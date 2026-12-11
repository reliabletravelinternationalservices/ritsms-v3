<script setup lang="ts">
import { computed } from 'vue'
import {
    CircleDot,
    CircleCheck,
    CirclePause,
    CircleMinus,
} from '@lucide/vue'

const props = defineProps<{
    state?: string | null
}>()

const stateConfig = computed(() => {
    const configs = {
        draft: {
            label: 'Draft',
            icon: CircleDot,
            class: 'text-orange-600',
            dot: 'bg-orange-500',
        },
        published: {
            label: 'Published',
            icon: CircleCheck,
            class: 'text-green-600',
            dot: 'bg-green-500',
        },
        archived: {
            label: 'Archived',
            icon: CirclePause,
            class: 'text-zinc-500',
            dot: 'bg-zinc-400',
        },
    }

    return configs[props.state?.toLowerCase() as keyof typeof configs] ?? {
        label: '',
        icon: CircleMinus,
        class: 'text-muted-foreground',
        dot: 'bg-muted-foreground/50',
    }
})
</script>

<template>
    <div class="inline-flex items-center gap-2">
        <span class="size-2 rounded-full shrink-0" :class="stateConfig.dot" />

        <span class="text-sm font-medium" :class="stateConfig.class">
            {{ stateConfig.label }}
        </span>
    </div>
</template>
