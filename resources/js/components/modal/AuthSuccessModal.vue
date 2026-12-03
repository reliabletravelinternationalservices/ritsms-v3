<script setup lang="ts">
import { computed, onUnmounted, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { Check, X } from '@lucide/vue';
import { SharedData } from '@/types';

const page = usePage<SharedData>();


const flashData = computed(() => {
    return page.props.flash
});

const show = ref(false);

let timeout: ReturnType<typeof setTimeout> | undefined;

function close() {
    clearTimeout(timeout);
    show.value = false;
}

watch(
    flashData,
    (flash) => {
        clearTimeout(timeout);

        show.value = !!flash?.message;

        if (flash?.message) {
            timeout = setTimeout(close, 3000);
        }
    },
    { immediate: true },
);

onUnmounted(() => clearTimeout(timeout));
</script>

<template>
    <Teleport to="body">
        <Transition name="success">
            <div v-if="show && flashData?.message"
                class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/40 p-4 backdrop-blur-[3px]"
                @click.self="close">
                <div role="alertdialog" aria-modal="true"
                    class="relative w-full max-w-sm rounded-2xl border border-border bg-background p-7 text-center shadow-2xl">
                    <button type="button" aria-label="Close"
                        class="absolute right-4 top-4 rounded-full p-2 text-muted-foreground hover:bg-muted"
                        @click="close">
                        <X class="size-4" />
                    </button>

                    <div class="mx-auto mb-5 flex size-16 items-center justify-center rounded-full bg-green-500/10">
                        <Check class="size-8 text-green-600" stroke-width="3" />
                    </div>

                    <h2 class="text-xl font-bold tracking-tight">
                        {{ flashData?.type === 'success' ? 'Success!' : 'Error!' }}
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-muted-foreground">
                        {{ flashData?.message }}
                    </p>

                    <div class="mt-6 h-1 overflow-hidden rounded-full bg-muted">
                        <div class="progress-bar h-full rounded-full bg-green-500" />
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<style scoped>
.success-enter-active,
.success-leave-active {
    transition: opacity 0.25s ease;
}

.success-enter-active>div,
.success-leave-active>div {
    transition: transform 0.3s ease, opacity 0.3s ease;
}

.success-enter-from,
.success-leave-to {
    opacity: 0;
}

.success-enter-from>div,
.success-leave-to>div {
    opacity: 0;
    transform: translateY(12px) scale(0.96);
}

.progress-bar {
    width: 100%;
    animation: progress 3s linear forwards;
    transform-origin: left;
}

@keyframes progress {
    to {
        transform: scaleX(0);
    }
}
</style>
