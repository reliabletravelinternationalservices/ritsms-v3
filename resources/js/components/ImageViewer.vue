
<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { Icon } from '@iconify/vue'
import type { ImageProps } from '@/pages/client/home/types'

interface Props {
    images: ImageProps[]
}

const props = defineProps<Props>()

// ==========================================
// VIEWER STATE
// ==========================================

const isOpen = ref(false)
const activeIndex = ref(0)
const zoom = ref(1)

const translateX = ref(0)
const translateY = ref(0)
const isDragging = ref(false)

const activeImage = computed(
    () => props.images[activeIndex.value]
)

const MIN_ZOOM = 1
const MAX_ZOOM = 4
const ZOOM_STEP = 0.5

// ==========================================
// BACKGROUND SCROLL LOCK
// ==========================================

let scrollPosition = 0
let isScrollLocked = false

let previousBodyStyles = {
    position: '',
    top: '',
    left: '',
    right: '',
    width: '',
    overflow: '',
}

let previousHtmlStyles = {
    overflow: '',
    overscrollBehavior: '',
}

const lockBackgroundScroll = () => {
    if (isScrollLocked) return

    scrollPosition = window.scrollY

    const body = document.body
    const html = document.documentElement

    // Save existing body styles
    previousBodyStyles = {
        position: body.style.position,
        top: body.style.top,
        left: body.style.left,
        right: body.style.right,
        width: body.style.width,
        overflow: body.style.overflow,
    }

    // Save existing HTML styles
    previousHtmlStyles = {
        overflow: html.style.overflow,
        overscrollBehavior: html.style.overscrollBehavior,
    }

    // Prevent background scrolling
    Object.assign(body.style, {
        position: 'fixed',
        top: `-${scrollPosition}px`,
        left: '0',
        right: '0',
        width: '100%',
        overflow: 'hidden',
    })

    html.style.overflow = 'hidden'
    html.style.overscrollBehavior = 'none'

    isScrollLocked = true
}

const unlockBackgroundScroll = () => {
    if (!isScrollLocked) return

    const body = document.body
    const html = document.documentElement

    // Restore original styles
    Object.assign(body.style, previousBodyStyles)

    html.style.overflow = previousHtmlStyles.overflow
    html.style.overscrollBehavior = previousHtmlStyles.overscrollBehavior

    isScrollLocked = false

    // Restore previous page position
    window.scrollTo(0, scrollPosition)
}

// ==========================================
// VIEWER CONTROLS
// ==========================================

const resetZoom = () => {
    zoom.value = MIN_ZOOM
    translateX.value = 0
    translateY.value = 0
    isDragging.value = false
}

const open = (index = 0) => {
    if (!props.images.length) return

    activeIndex.value = Math.max(
        0,
        Math.min(index, props.images.length - 1)
    )

    resetZoom()
    pointers.clear()

    lockBackgroundScroll()

    isOpen.value = true
}

const close = () => {
    isOpen.value = false

    unlockBackgroundScroll()

    resetZoom()
    pointers.clear()
}

const zoomIn = () => {
    zoom.value = Math.min(
        zoom.value + ZOOM_STEP,
        MAX_ZOOM
    )
}

const zoomOut = () => {
    zoom.value = Math.max(
        zoom.value - ZOOM_STEP,
        MIN_ZOOM
    )

    if (zoom.value === MIN_ZOOM) {
        translateX.value = 0
        translateY.value = 0
    }
}

const toggleZoom = () => {
    if (zoom.value > MIN_ZOOM) {
        resetZoom()
    } else {
        zoom.value = 2
    }
}

// ==========================================
// IMAGE NAVIGATION
// ==========================================

const nextImage = () => {
    if (activeIndex.value >= props.images.length - 1) return

    activeIndex.value++
    resetZoom()
    pointers.clear()
}

const prevImage = () => {
    if (activeIndex.value <= 0) return

    activeIndex.value--
    resetZoom()
    pointers.clear()
}

// ==========================================
// POINTER EVENTS: DRAG + PINCH ZOOM
// ==========================================

interface PointerPosition {
    x: number
    y: number
}

const pointers = new Map<number, PointerPosition>()

let dragStartX = 0
let dragStartY = 0

let initialTranslateX = 0
let initialTranslateY = 0

let initialPinchDistance = 0
let initialPinchZoom = 1

const getPointerDistance = () => {
    const positions = [...pointers.values()]

    if (positions.length < 2) return 0

    const dx = positions[0].x - positions[1].x
    const dy = positions[0].y - positions[1].y

    return Math.sqrt(dx * dx + dy * dy)
}

const handlePointerDown = (event: PointerEvent) => {
    if (event.pointerType === 'mouse' && event.button !== 0) return

    event.preventDefault()

    const element = event.currentTarget as HTMLElement

    element.setPointerCapture(event.pointerId)

    pointers.set(event.pointerId, {
        x: event.clientX,
        y: event.clientY,
    })

    if (pointers.size === 1) {
        if (zoom.value <= MIN_ZOOM) return

        isDragging.value = true

        dragStartX = event.clientX
        dragStartY = event.clientY

        initialTranslateX = translateX.value
        initialTranslateY = translateY.value
    }

    if (pointers.size === 2) {
        isDragging.value = false

        initialPinchDistance = getPointerDistance()
        initialPinchZoom = zoom.value
    }
}

const handlePointerMove = (event: PointerEvent) => {
    if (!pointers.has(event.pointerId)) return

    event.preventDefault()

    pointers.set(event.pointerId, {
        x: event.clientX,
        y: event.clientY,
    })

    // PINCH ZOOM
    if (pointers.size === 2) {
        const distance = getPointerDistance()

        if (initialPinchDistance > 0) {
            zoom.value = Math.min(
                MAX_ZOOM,
                Math.max(
                    MIN_ZOOM,
                    initialPinchZoom * (distance / initialPinchDistance)
                )
            )

            if (zoom.value === MIN_ZOOM) {
                translateX.value = 0
                translateY.value = 0
            }
        }

        return
    }

    // DRAG IMAGE
    if (pointers.size === 1 && isDragging.value) {
        translateX.value =
            initialTranslateX + (event.clientX - dragStartX)

        translateY.value =
            initialTranslateY + (event.clientY - dragStartY)
    }
}

const handlePointerUp = (event: PointerEvent) => {
    pointers.delete(event.pointerId)

    if (pointers.size === 0) {
        isDragging.value = false
        initialPinchDistance = 0
    }

    // Continue dragging with remaining finger
    if (pointers.size === 1 && zoom.value > MIN_ZOOM) {
        const remaining = [...pointers.values()][0]

        dragStartX = remaining.x
        dragStartY = remaining.y

        initialTranslateX = translateX.value
        initialTranslateY = translateY.value

        isDragging.value = true
    }
}

const handlePointerCancel = (event: PointerEvent) => {
    pointers.delete(event.pointerId)

    if (pointers.size === 0) {
        isDragging.value = false
        initialPinchDistance = 0
    }
}

// ==========================================
// DOUBLE CLICK / DOUBLE TAP
// ==========================================

let lastTapTime = 0

const handleDoubleClick = () => {
    toggleZoom()
}

const handleTouchTap = (event: MouseEvent) => {
    if (event.detail > 1) return

    const now = Date.now()

    if (now - lastTapTime < 300) {
        toggleZoom()
        lastTapTime = 0
    } else {
        lastTapTime = now
    }
}

// ==========================================
// MOUSE WHEEL ZOOM
// ==========================================

const handleWheel = (event: WheelEvent) => {
    event.preventDefault()

    if (event.deltaY < 0) {
        zoomIn()
    } else {
        zoomOut()
    }
}

// ==========================================
// KEYBOARD SHORTCUTS
// ==========================================

const handleKeydown = (event: KeyboardEvent) => {
    if (!isOpen.value) return

    switch (event.key) {
        case 'Escape':
            close()
            break

        case 'ArrowRight':
            nextImage()
            break

        case 'ArrowLeft':
            prevImage()
            break

        case '+':
        case '=':
            zoomIn()
            break

        case '-':
            zoomOut()
            break

        case '0':
            resetZoom()
            break
    }
}

// ==========================================
// LIFECYCLE
// ==========================================

onMounted(() => {
    window.addEventListener('keydown', handleKeydown)
})

onUnmounted(() => {
    window.removeEventListener('keydown', handleKeydown)

    unlockBackgroundScroll()

    pointers.clear()
})

// ==========================================
// EXPOSE OPEN METHOD TO PARENT
// ==========================================

defineExpose({
    open,
    close,
})
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition-opacity duration-200"
            leave-active-class="transition-opacity duration-200"
            enter-from-class="opacity-0"
            leave-to-class="opacity-0"
        >
            <div
                v-if="isOpen && activeImage"
                class="fixed inset-0 z-[9999] flex flex-col bg-black/95 overscroll-none touch-none"
                style="height: 100dvh;"
                @touchmove.prevent
            >
                <!-- TOP TOOLBAR -->
                <div
                    class="relative z-30 flex shrink-0 items-center justify-between px-4 py-3 text-white md:px-6"
                >
                    <div class="text-sm font-medium tabular-nums">
                        {{ activeIndex + 1 }} / {{ images.length }}
                    </div>

                    <div class="flex items-center gap-2">
                        <!-- ZOOM OUT -->
                        <button
                            type="button"
                            aria-label="Zoom out"
                            :disabled="zoom <= MIN_ZOOM"
                            class="rounded-full bg-white/10 p-2 transition hover:bg-white/20 disabled:opacity-30"
                            @click="zoomOut"
                        >
                            <Icon
                                icon="material-symbols:remove"
                                width="22"
                                height="22"
                            />
                        </button>

                        <!-- ZOOM LEVEL -->
                        <button
                            type="button"
                            aria-label="Reset zoom"
                            class="min-w-12 text-center text-sm tabular-nums"
                            @click="resetZoom"
                        >
                            {{ Math.round(zoom * 100) }}%
                        </button>

                        <!-- ZOOM IN -->
                        <button
                            type="button"
                            aria-label="Zoom in"
                            :disabled="zoom >= MAX_ZOOM"
                            class="rounded-full bg-white/10 p-2 transition hover:bg-white/20 disabled:opacity-30"
                            @click="zoomIn"
                        >
                            <Icon
                                icon="material-symbols:add"
                                width="22"
                                height="22"
                            />
                        </button>

                        <!-- CLOSE -->
                        <button
                            type="button"
                            aria-label="Close viewer"
                            class="ml-2 rounded-full bg-white/10 p-2 transition hover:bg-white/20"
                            @click="close"
                        >
                            <Icon
                                icon="material-symbols:close"
                                width="24"
                                height="24"
                            />
                        </button>
                    </div>
                </div>

                <!-- IMAGE VIEW AREA -->
                <div
                    class="relative flex min-h-0 flex-1 items-center justify-center overflow-hidden px-2 pb-4 md:px-16 overscroll-none touch-none"
                >
                    <!-- PREVIOUS -->
                    <button
                        v-if="images.length > 1"
                        type="button"
                        aria-label="Previous image"
                        :disabled="activeIndex === 0"
                        class="absolute left-2 z-20 hidden rounded-full bg-white/10 p-3 text-white transition hover:bg-white/20 disabled:opacity-30 md:block"
                        @click="prevImage"
                    >
                        <Icon
                            icon="material-symbols:chevron-left"
                            width="32"
                            height="32"
                        />
                    </button>

                    <!-- IMAGE -->
                    <img
                        :key="activeImage.id"
                        :src="activeImage.src"
                        :alt="activeImage.alt"
                        draggable="false"
                        class="max-h-full max-w-full select-none object-contain touch-none overscroll-none"
                        :class="
                            zoom > 1
                                ? isDragging
                                    ? 'cursor-grabbing'
                                    : 'cursor-grab'
                                : 'cursor-zoom-in'
                        "
                        :style="{
                            transform: `translate(${translateX}px, ${translateY}px) scale(${zoom})`,
                            transition: isDragging ? 'none' : 'transform 0.2s ease',
                        }"
                        @pointerdown="handlePointerDown"
                        @pointermove="handlePointerMove"
                        @pointerup="handlePointerUp"
                        @pointercancel="handlePointerCancel"
                        @lostpointercapture="handlePointerCancel"
                        @dblclick.prevent="handleDoubleClick"
                        @click="handleTouchTap"
                        @wheel.prevent="handleWheel"
                    />

                    <!-- NEXT -->
                    <button
                        v-if="images.length > 1"
                        type="button"
                        aria-label="Next image"
                        :disabled="activeIndex === images.length - 1"
                        class="absolute right-2 z-20 hidden rounded-full bg-white/10 p-3 text-white transition hover:bg-white/20 disabled:opacity-30 md:block"
                        @click="nextImage"
                    >
                        <Icon
                            icon="material-symbols:chevron-right"
                            width="32"
                            height="32"
                        />
                    </button>
                </div>

                <!-- INSTRUCTIONS -->
                <div class="shrink-0 px-4 pb-5 text-center text-xs text-white/60">
                    <span class="md:hidden">
                        Pinch to zoom · Double tap to zoom · Drag to move
                    </span>

                    <span class="hidden md:inline">
                        Scroll to zoom · Double click to zoom · Drag to move ·
                        Arrow keys to navigate · 0 to reset
                    </span>
                </div>

                <!-- MOBILE NAVIGATION -->
                <div
                    v-if="images.length > 1"
                    class="absolute bottom-16 left-0 right-0 z-30 flex justify-center gap-5 md:hidden"
                >
                    <button
                        type="button"
                        aria-label="Previous image"
                        :disabled="activeIndex === 0"
                        class="rounded-full bg-white/10 p-3 text-white transition hover:bg-white/20 disabled:opacity-30"
                        @click="prevImage"
                    >
                        <Icon
                            icon="material-symbols:chevron-left"
                            width="28"
                            height="28"
                        />
                    </button>

                    <button
                        type="button"
                        aria-label="Next image"
                        :disabled="activeIndex === images.length - 1"
                        class="rounded-full bg-white/10 p-3 text-white transition hover:bg-white/20 disabled:opacity-30"
                        @click="nextImage"
                    >
                        <Icon
                            icon="material-symbols:chevron-right"
                            width="28"
                            height="28"
                        />
                    </button>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
