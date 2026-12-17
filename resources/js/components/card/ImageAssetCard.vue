<script setup lang="ts">
import { AssetType, ImageData } from '@/types/media';
import { GripVertical, Trash2 } from '@lucide/vue';
import { computed } from 'vue';
import { Input } from '../ui/input';
import Label from '../form/Label.vue';
import { Button } from '../ui/button';
import AppImage from '../AppImage.vue';
import { formatFileSize } from '@/lib/utils';

const props = defineProps<{ image: ImageData }>()


const emit = defineEmits<{
    rename: [value: string | number]
    remove: [key: string]
}>()


const isNew = computed(() => props.image.type === AssetType.NEW)

</script>

<template>
    <article class="group overflow-hidden rounded-xl border bg-card transition-shadow hover:shadow-sm">

        <!-- Image Preview -->
        <div class="relative aspect-[16/10] overflow-hidden bg-muted">

            <AppImage :src="image.url" :alt="image.name"
                class="size-full object-cover transition-transform duration-300 group-hover:scale-105" />

            <!-- Order -->
            <div class="absolute left-3 top-3 flex items-center gap-2">
                <span
                    class="flex size-7 items-center justify-center rounded-lg bg-black/70 text-xs font-semibold text-white backdrop-blur">
                    {{ image.sort_order + 1 }}
                </span>

                <span class="rounded-md px-2 py-1 text-[10px] font-medium backdrop-blur" :class="isNew
                    ? 'bg-blue-500/90 text-white'
                    : 'bg-black/70 text-white'">
                    {{ isNew ? 'New Image' : 'Existing' }}
                </span>
            </div>
            <span
                class="drag-handle absolute right-3 top-3 flex items-center gap-2 size-7 justify-center rounded-lg bg-black/30  group-hover:bg-black/50 text-xs font-semibold text-white cursor-grab">
                <GripVertical class="size-3.5 shrink-0" />
            </span>
        </div>

        <!-- Image Details -->
        <div class="space-y-3 p-3">

            <div class="space-y-1.5">
                <Label :for="`hotel-image-${image.key}`" title="Image Name" required />
                <Input :id="`hotel-image-${image.key}`" :model-value="image.name" placeholder="Enter hotel name"
                    class="h-9 text-sm" @update:model-value="(payload) => emit('rename', payload)" />
            </div>

            <div class="flex items-center justify-between border-t pt-2">
                <div class="flex min-w-0 items-center gap-1.5 text-xs text-muted-foreground">
                    <span>
                        {{ formatFileSize(image.size) }}
                    </span>
                </div>

                <Button type="button" variant="ghost" size="sm"
                    class="h-7 gap-1.5 text-xs text-destructive hover:bg-destructive/10 hover:text-destructive"
                    @click="emit('remove', image.key)">
                    <Trash2 class="size-3.5" />
                    Remove
                </Button>
            </div>
        </div>

    </article>
</template>