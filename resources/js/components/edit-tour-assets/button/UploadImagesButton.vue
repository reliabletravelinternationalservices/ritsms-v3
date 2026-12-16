<script setup lang="ts">
import { Upload } from '@lucide/vue'
import { ref } from 'vue'

const props = defineProps<{
    remainingUpload: number
}>()

const imageInput = ref<HTMLInputElement | null>(null)

const emit = defineEmits<{
    upload: [files: File[]]
}>()


function handleImageUpload(event: Event) {
    const input = event.target as HTMLInputElement
    const files = Array.from(input.files ?? [])

    const remaining = props.remainingUpload
    const selectedFiles = files.slice(0, remaining)
    emit('upload', selectedFiles)
    input.value = ''
}


</script>

<template>
    <button type="button"
        class="group flex aspect-[4/3] w-full flex-col items-center justify-center gap-2 rounded-lg border border-dashed border-border bg-muted/20 text-muted-foreground transition-colors hover:border-primary/50 hover:bg-primary/5 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
        @click="imageInput?.click()">
        <input ref="imageInput" type="file" accept="image/*" multiple class="hidden" @change="handleImageUpload" />

        <div
            class="flex size-10 items-center justify-center rounded-full bg-muted transition-colors group-hover:bg-primary/10">
            <Upload class="size-4 transition-transform group-hover:-translate-y-0.5" />
        </div>

        <div class="flex flex-col items-center gap-1">
            <span class="text-xs font-semibold">
                Add images
            </span>

            <span class="text-[10px] text-muted-foreground">
                {{ remainingUpload }} remaining
            </span>
        </div>
    </button>
</template>
