<script setup lang="ts">
import AppImage from '@/components/AppImage.vue';
import { GripVertical, Trash2, Plus, Check } from '@lucide/vue'
import Button from '@/components/ui/button/Button.vue';
import Input from '@/components/ui/input/Input.vue';
import { ImageData } from '@/types/media';
import { formatFileSize } from '@/lib/utils';

defineProps<{ image: ImageData }>()

const emit = defineEmits<{ remove: [key: string], rename: [value?: string] }>()
</script>

<template>
    <div class="group min-w-0 overflow-hidden rounded-lg border bg-background">
        <!-- PREVIEW -->
        <div class="relative aspect-[4/3] cursor-grab bg-muted active:cursor-grabbing">
            <AppImage :src="image.url" :alt="image.name" class="size-full" />

            <!-- SORT ORDER -->
            <span
                class="absolute left-2 top-2 flex size-6 items-center justify-center rounded-md bg-background/90 text-[10px] font-semibold shadow-sm">
                {{ image.sort_order + 1 }}
            </span>


            <!-- DRAG HANDLE -->
            <div
                class="drag-handle absolute right-2 top-2 z-10 flex size-8 cursor-grab items-center justify-center rounded-md bg-black/50 text-white backdrop-blur-sm active:cursor-grabbing">
                <GripVertical class="pointer-events-none size-4" />
            </div>

            <!-- TYPE INDICATOR -->
            <div class="absolute bottom-2 left-2  flex items-center gap-1 rounded-md px-2 py-1 text-[10px] font-semibold shadow-sm backdrop-blur-sm"
                :class="image.type === 'new'
                    ? 'bg-blue-500/90 text-white'
                    : 'bg-background/90 text-muted-foreground'">
                <Plus v-if="image.type === 'new'" class="size-3" />
                <Check v-else class="size-3" />

                {{ image.type === 'new' ? 'New' : 'Existing' }}
            </div>



            <!-- REMOVE -->
            <Button type="button" size="icon" variant="destructive" @click="emit('remove', image.key)"
                class="absolute bottom-2 right-2 size-7 rounded-md opacity-100 sm:opacity-0 sm:group-hover:opacity-100">
                <Trash2 class="size-3.5" />
            </Button>
        </div>

        <!-- DETAILS -->
        <div class="space-y-1.5 p-2.5">
            <Input placeholder="Image name" class="h-8 text-xs" :model-value="image.name"
                @update:model-value="(payload) => emit('rename', payload.toString())" />

            <p class="text-[10px] text-muted-foreground">
                {{ formatFileSize(image.size) }}
            </p>
        </div>
    </div>
</template>
