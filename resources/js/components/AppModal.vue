<script setup lang="ts">
import { computed } from 'vue'
import { X } from '@lucide/vue'

interface Props {
    open?: boolean
    dismissible?: boolean
    showDismiss?: boolean
    title?: string
    description?: string
    width?: 'small' | 'medium' | 'large' | 'extra-large'
}

const props = withDefaults(defineProps<Props>(), {
    open: false,
    dismissible: true,
    showDismiss: true,
    width: 'medium',
})

const emit = defineEmits<{
    'update:open': [value: boolean]
}>()

const isOpen = computed({
    get: () => props.open,
    set: (value) => emit('update:open', value),
})

const widthClasses: Record<NonNullable<Props['width']>, string> = {
    small: 'max-w-sm',
    medium: 'max-w-lg',
    large: 'max-w-2xl',
    "extra-large": 'max-w-4xl',
}

const modalWidth = computed(() => widthClasses[props.width])

function close() {
    if (!props.dismissible) return

    isOpen.value = false
}

function handleBackdropClick(event: MouseEvent) {
    if (event.target === event.currentTarget) {
        close()
    }
}
</script>

<template>
    <Transition name="modal">
        <div v-if="open"
            class="absolute inset-0 z-50 flex h-full w-full items-center justify-center overflow-y-auto p-3 sm:p-6"
            @click="handleBackdropClick">
            <!-- Backdrop -->
            <div class="absolute inset-0 bg-background/80 backdrop-blur-sm" aria-hidden="true" />

            <!-- Modal -->
            <div class="relative z-10 flex max-h-full w-full flex-col overflow-hidden rounded-xl border border-border bg-background text-foreground shadow-2xl"
                :class="modalWidth" role="dialog" aria-modal="true" @click.stop>
                <!-- Header -->
                <div
                    class="relative flex w-full  min-h-16 shrink-0 flex-col border-b border-border px-4 py-4 pr-14 sm:px-6 sm:py-5 sm:pr-16">
                    <h2 v-if="title" class="text-base font-semibold leading-6 tracking-tight sm:text-lg">
                        {{ title }}
                    </h2>

                    <p v-if="description" class="mt-1 text-sm leading-5 text-muted-foreground">
                        {{ description }}
                    </p>

                    <!-- Always positioned on the right -->
                    <button v-if="showDismiss" type="button"
                        class="absolute right-4 top-4 inline-flex size-8 shrink-0 items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-muted hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none sm:right-6 sm:top-5"
                        aria-label="Close modal" :disabled="!dismissible" @click="close">
                        <X class="size-4" />
                    </button>
                </div>

                <!-- Content -->
                <div v-if="$slots.content || $slots.default"
                    class="min-h-0 flex-1 overflow-y-auto px-4 py-4 sm:px-6 sm:py-5">
                    <slot name="content">
                        <slot />
                    </slot>
                </div>

                <!-- Footer -->
                <div v-if="$slots.footer"
                    class="flex shrink-0 flex-col-reverse gap-2 border-t border-border bg-muted/30 px-4 py-4 sm:flex-row sm:items-center sm:justify-end sm:px-6">
                    <slot name="footer" />
                </div>
            </div>
        </div>
    </Transition>
</template>

<style scoped>
.modal-enter-active,
.modal-leave-active {
    transition:
        opacity 0.2s ease,
        transform 0.2s ease;
}

.modal-enter-from,
.modal-leave-to {
    opacity: 0;
}

.modal-enter-from .relative,
.modal-leave-to .relative {
    transform: translateY(8px) scale(0.98);
}
</style>
