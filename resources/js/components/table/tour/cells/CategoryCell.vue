<script setup lang="ts">
import { computed } from 'vue'
import {
    Plane,
    PlaneLanding,
    MapPin,
    Minus,
} from '@lucide/vue'

const props = defineProps<{
    category?: string | null
}>()

const categoryConfig = computed(() => {
    const configs = {
        outbound: {
            label: 'Outbound',
            icon: Plane,
            class: 'bg-blue-500/10 text-blue-600 ring-blue-500/20',
        },
        inbound: {
            label: 'Inbound',
            icon: PlaneLanding,
            class: 'bg-emerald-500/10 text-emerald-600 ring-emerald-500/20',
        },
        domestic: {
            label: 'Domestic',
            icon: MapPin,
            class: 'bg-amber-500/10 text-amber-600 ring-amber-500/20',
        },
    }

    return configs[props.category?.toLowerCase() as keyof typeof configs] ?? {
        label: '',
        icon: Minus,
        class: 'bg-muted text-muted-foreground ring-border',
    }
})
</script>

<template>
    <span class="inline-flex w-fit items-center gap-1.5 rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset"
        :class="categoryConfig.class">
        <component :is="categoryConfig.icon" class="size-3.5 shrink-0" :stroke-width="2" />

        {{ categoryConfig.label }}
    </span>
</template>