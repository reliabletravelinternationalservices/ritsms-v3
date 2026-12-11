<script setup lang="ts">
import { computed } from 'vue'
import {
    Globe,
    LockKeyhole,
    Minus,
} from '@lucide/vue'

const props = defineProps<{
    visibility?: string | null
}>()

const visibilityConfig = computed(() => {
    const configs = {
        public: {
            label: 'Public',
            icon: Globe,
            class: 'text-sky-600',
        },
        private: {
            label: 'Private',
            icon: LockKeyhole,
            class: 'text-violet-600',
        },
    }

    return configs[props.visibility?.toLowerCase() as keyof typeof configs] ?? {
        label: '',
        icon: Minus,
        class: 'text-muted-foreground',
    }
})
</script>

<template>
    <span class="inline-flex items-center gap-1.5 text-sm font-medium" :class="visibilityConfig.class">
        <component :is="visibilityConfig.icon" class="size-4 shrink-0" :stroke-width="1.8" />

        {{ visibilityConfig.label }}
    </span>
</template>
