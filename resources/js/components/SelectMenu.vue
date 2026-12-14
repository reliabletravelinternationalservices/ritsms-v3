<script setup lang="ts">

import {
    Select,
    SelectContent,
    SelectItem,
    SelectPortal,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select'

import type { AcceptableValue } from 'reka-ui'
import { X } from '@lucide/vue'

export interface SelectOption {
    label: string
    value: string
}

interface Props {
    title?: string
    options: SelectOption[]
    placeholder?: string
    modelValue?: string
    disabled?: boolean
    enableClear?: boolean
    class?: string
}

const props = withDefaults(defineProps<Props>(), {
    placeholder: 'Select...',
    modelValue: '',
    disabled: false,
    enableClear: true,
})

const emit = defineEmits<{
    'update:modelValue': [value: string]
    change: [value: string]
}>()

function handleChange(value: AcceptableValue) {
    if (typeof value !== 'string') return

    emit('update:modelValue', value)
    emit('change', value)
}

function clearValue(event: MouseEvent) {
    event.preventDefault()
    event.stopPropagation()

    emit('update:modelValue', '')
    emit('change', '')
}
</script>

<template>
    <Select :title="title" :model-value="props.modelValue" :disabled="props.disabled"
        @update:model-value="handleChange">
        <SelectTrigger class="w-full" :class="props.class">
            <SelectValue :placeholder="props.placeholder" />

            <button v-if="props.enableClear && props.modelValue" type="button" aria-label="Clear selection"
                title="Clear selection"
                class="ml-auto shrink-0 rounded-sm opacity-50 transition-opacity hover:opacity-100"
                :disabled="props.disabled" @pointerdown.stop @click="clearValue">
                <X class="size-4" />
            </button>
        </SelectTrigger>

        <!-- Render dropdown outside modal DOM -->
        <SelectPortal>
            <SelectContent position="popper" class="z-[10000] max-h-60 overflow-y-auto">
                <SelectItem v-for="option in props.options" :key="option.value" :value="option.value">
                    {{ option.label }}
                </SelectItem>
            </SelectContent>
        </SelectPortal>
    </Select>
</template>
