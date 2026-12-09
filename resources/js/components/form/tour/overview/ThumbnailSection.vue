<script setup lang="ts">
import { ref, watch, computed, onBeforeUnmount } from 'vue'
import { ImagePlus, Upload, X, Image as ImageIcon } from '@lucide/vue'
import InputError from '@/components/InputError.vue'
import { useTourFormProvider } from '@/provider/form/tour/tour-form-provider'
import Label from '../../Label.vue'

const { form } = useTourFormProvider()

const inputRef = ref<HTMLInputElement | null>(null)
const previewUrl = ref<string | null>(null)

const currentPreview = computed(() => {
    return previewUrl.value || form.existing_thumbnail
})

function openFilePicker() {
    if (!form.processing) {
        inputRef.value?.click()
    }
}

function handleFileChange(event: Event) {
    const input = event.target as HTMLInputElement
    const file = input.files?.[0]

    if (!file) return

    if (!file.type.startsWith('image/')) {
        input.value = ''
        return
    }

    // A new image replaces the existing thumbnail.
    form.thumbnail = file
    form.remove_thumbnail = false

    input.value = ''
}

function removeThumbnail() {
    const hasExistingThumbnail = !!form.existing_thumbnail

    if (previewUrl.value) {
        URL.revokeObjectURL(previewUrl.value)
        previewUrl.value = null
    }

    form.thumbnail = null
    form.existing_thumbnail = null

    // Only request server-side deletion if an existing image was present.
    form.remove_thumbnail = hasExistingThumbnail
}

watch(
    () => form.thumbnail,
    (file) => {
        if (previewUrl.value) {
            URL.revokeObjectURL(previewUrl.value)
            previewUrl.value = null
        }

        if (file instanceof File) {
            previewUrl.value = URL.createObjectURL(file)
        }
    },
    { immediate: true },
)

onBeforeUnmount(() => {
    if (previewUrl.value) {
        URL.revokeObjectURL(previewUrl.value)
    }
})
</script>

<template>
    <section class="space-y-2">
        <div class="w-full border-b-2 border-foreground py-2 text-md font-bold uppercase">
            <span>Thumbnail</span>
        </div>

        <div class="flex flex-col items-center justify-center gap-3 rounded-md bg-zinc-100 p-3">
            <div class="w-full max-w-lg space-y-1">
                <Label title="Tour Thumbnail" optional />

                <div
                    class="w-full overflow-hidden rounded-lg border border-dashed border-muted-foreground/30 bg-background">
                    <!-- IMAGE PREVIEW -->
                    <div v-if="currentPreview" class="relative w-full">
                        <img :src="currentPreview" alt="Tour thumbnail preview"
                            class="aspect-video w-full object-cover" />

                        <div
                            class="absolute inset-x-0 bottom-0 flex w-full items-center justify-between bg-gradient-to-t from-black/70 to-transparent p-2 pt-6">
                            <div class="flex items-center gap-1.5 text-white">
                                <ImageIcon class="size-3.5" />
                                <span class="text-xs font-medium">
                                    Thumbnail Preview
                                </span>
                            </div>

                            <div class="flex gap-1.5">
                                <button type="button" @click="openFilePicker" :disabled="form.processing"
                                    class="rounded-md bg-white px-2.5 py-1 text-xs font-semibold text-black hover:bg-zinc-200">
                                    Replace
                                </button>

                                <button type="button" @click="removeThumbnail" :disabled="form.processing"
                                    class="rounded-md bg-red-500 p-1.5 text-white hover:bg-red-600"
                                    aria-label="Remove thumbnail">
                                    <X class="size-3.5" />
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- EMPTY UPLOAD -->
                    <button v-else type="button" @click="openFilePicker" :disabled="form.processing"
                        class="flex min-h-32 w-full flex-col items-center justify-center gap-2 p-3 text-center hover:bg-muted/40">
                        <div class="flex size-9 items-center justify-center rounded-full bg-muted">
                            <ImagePlus class="size-5 text-muted-foreground" />
                        </div>

                        <div class="space-y-0.5">
                            <p class="text-xs font-semibold">
                                Upload tour thumbnail
                            </p>

                            <p class="text-[11px] text-muted-foreground">
                                Click to browse and select an image
                            </p>
                        </div>

                        <span class="rounded-md border px-2.5 py-1 text-[11px] font-medium">
                            <Upload class="mr-1 inline size-3" />
                            Choose Image
                        </span>
                    </button>

                    <input ref="inputRef" type="file" accept="image/jpeg,image/png,image/webp" class="hidden"
                        :disabled="form.processing" @change="handleFileChange" />
                </div>

                <div class="flex w-full justify-between text-[11px] text-muted-foreground">
                    <span>JPG, PNG, WebP</span>
                    <span>Recommended: 16:9</span>
                </div>

                <InputError :message="form.errors.thumbnail" />
            </div>

            <!-- INFORMATION -->
            <div class="flex w-full max-w-lg gap-2 rounded-md border border-blue-200 bg-blue-50 p-2.5 text-blue-900">
                <ImageIcon class="mt-0.5 size-4 shrink-0" />

                <div class="space-y-0.5 text-[11px]">
                    <p class="font-semibold">About the tour thumbnail</p>

                    <p class="leading-relaxed text-blue-800">
                        Used as the main visual representation of your tour in cards,
                        package listings, search results, and website previews.
                        Choose a clear image that best represents the experience.
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>
