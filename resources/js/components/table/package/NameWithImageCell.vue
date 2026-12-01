<script setup lang="ts">
import { Media } from '@/types/media';
import { Icon } from '@iconify/vue';

interface Props {
    image?: Media;
    name: string;
}

defineProps<Props>();
</script>

<template>
    <div class="flex items-center gap-2">
        <span class="flex items-center justify-center">
            <div v-if="image && image.url" class="w-10 h-10 rounded-sm overflow-hidden">
                <img class="w-full h-full object-cover rounded-sm" :src="image.url" :alt="image.alt_text">
            </div>
            <div v-else class="w-10 h-10 bg-gray-200 flex items-center justify-center rounded-sm">
                <Icon icon="mdi:image-off" width="24" height="24" class="text-gray-400" />
            </div>
        </span>
        
        <span class="font-semibold line-clamp-2">
            {{ name }}
        </span>
    </div>
</template>