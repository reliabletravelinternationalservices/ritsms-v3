<script setup lang="ts">
import { ref, watch } from 'vue'
import { ImageOff, Image as ImageIcon } from '@lucide/vue'

interface Props {
    src?: string | null
    alt?: string
}

const props = defineProps<Props>()

const hasError = ref(false)
const isLoaded = ref(false)

watch(
    () => props.src,
    () => {
        hasError.value = false
        isLoaded.value = false
    },
)
</script>

<template>
    <div class="relative flex items-center justify-center overflow-hidden bg-muted">
        <img v-if="props.src && !hasError" :src="props.src" :alt="alt" class="size-full object-cover"
            :class="{ 'opacity-0': !isLoaded }" @load="isLoaded = true" @error="hasError = true" />

        <!-- Empty state -->
        <ImageIcon v-if="!props.src" class="size-6 text-muted-foreground" :stroke-width="1.5" />

        <!-- Error state -->
        <ImageOff v-else-if="hasError" class="size-6 text-destructive" :stroke-width="1.5" />
    </div>
</template>
