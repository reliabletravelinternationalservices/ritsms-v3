<script setup lang="ts">
import { ref, useAttrs } from 'vue'
import { Button, buttonVariants } from '../ui/button'
import { Plus } from '@lucide/vue'

type Props = {
    accept?: string
    multiple?: boolean
    size?: NonNullable<Parameters<typeof buttonVariants>[0]>['size']
    variant?: NonNullable<Parameters<typeof buttonVariants>[0]>['variant']
}

defineOptions({
    inheritAttrs: false,
})

withDefaults(defineProps<Props>(), {
    accept: '*/*',
    multiple: false,
    size: 'sm',
    variant: 'outline',
})

const emit = defineEmits<{
    change: [files: File[]]
}>()

const attrs = useAttrs()
const fileInput = ref<HTMLInputElement | null>(null)

function openFilePicker() {
    fileInput.value?.click()
}

function handleChange(event: Event) {
    const input = event.target as HTMLInputElement

    if (!input.files?.length) return

    emit('change', Array.from(input.files))
    input.value = ''
}
</script>

<template>
    <div>
        <Button v-bind="attrs" type="button" :size="size" :variant="variant" @click="openFilePicker">
            <slot>
                <Plus class="size-4" />
                Add Files
            </slot>
        </Button>

        <input ref="fileInput" type="file" :accept="accept" :multiple="multiple" class="hidden"
            @change="handleChange" />
    </div>
</template>