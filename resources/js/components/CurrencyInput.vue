<script setup lang="ts">
import { ref, watch } from 'vue'
import { Icon } from '@iconify/vue'
import { Input } from '@/components/ui/input'

interface Props {
    modelValue?: number | string | null
    placeholder?: string
}

const props = withDefaults(defineProps<Props>(), {
    placeholder: 'e.g. 4,400.00',
})

const emit = defineEmits<{
    (e: 'update:modelValue', value: number | null): void
}>()

const inputValue = ref('')

const formatNumber = (value: number) => {
    return value.toLocaleString('en-PH', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2,
    })
}

const formatInput = (value: string) => {
    let cleaned = value.replace(/[^0-9.]/g, '')

    const parts = cleaned.split('.')

    if (parts.length > 2) {
        cleaned = parts[0] + '.' + parts.slice(1).join('')
    }

    if (cleaned.startsWith('.')) {
        cleaned = '0' + cleaned
    }

    const [integer, decimal] = cleaned.split('.')

    const formattedInteger = Number(integer || 0).toLocaleString('en-PH')

    return decimal !== undefined
        ? `${formattedInteger}.${decimal.slice(0, 2)}`
        : formattedInteger
}

watch(
    () => props.modelValue,
    (value) => {
        if (value === null || value === undefined || value === '') {
            inputValue.value = ''
            return
        }

        const numeric = Number(value)

        inputValue.value = Number.isFinite(numeric)
            ? formatNumber(numeric)
            : ''
    },
    { immediate: true },
)

const onInput = (value: string | number) => {
    const raw = String(value)

    if (!raw.trim()) {
        inputValue.value = ''
        emit('update:modelValue', null)
        return
    }

    const formatted = formatInput(raw)

    inputValue.value = formatted

    const numeric = Number(formatted.replace(/,/g, ''))

    emit(
        'update:modelValue',
        Number.isFinite(numeric) ? numeric : null,
    )
}
</script>

<template>
    <div class="relative">
        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground">
            <Icon icon="mdi:currency-php" class="text-lg" />
        </span>

        <Input v-bind="$attrs" type="text" inputmode="decimal" class="pl-10" :model-value="inputValue"
            :placeholder="placeholder" @update:model-value="onInput" />
    </div>
</template>
