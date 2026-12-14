<script setup lang="ts">
import { computed, ref, watch, onBeforeUnmount } from 'vue'
import {
    Image as ImageIcon,
    Clock3,
    Tag,
    Map,
    Sparkles,
    CheckCircle2,
    XCircle,
    ShieldCheck,
    FileText,
} from '@lucide/vue'

import AppModal from '@/components/AppModal.vue'
import { useTourFormProvider } from '@/provider/form/tour/tour-form-provider'

interface Props {
    open: boolean
}

const props = defineProps<Props>()

const emit = defineEmits<{
    'update:open': [value: boolean]
}>()

const { form } = useTourFormProvider()

const isOpen = computed({
    get: () => props.open,
    set: (value) => emit('update:open', value),
})

// ==========================================
// THUMBNAIL PREVIEW
// ==========================================

const previewUrl = ref<string | null>(null)

const thumbnailPreview = computed(() => {
    return previewUrl.value || form.existing_thumbnail
})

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

// ==========================================
// CONTENT HELPERS
// ==========================================

function hasContent(value: string | null | undefined): boolean {
    if (!value) return false

    // Remove HTML tags and empty Tiptap formatting
    const plainText = value
        .replace(/<[^>]*>/g, '')
        .replace(/&nbsp;|&#160;/gi, ' ')
        .replace(/&amp;/gi, '&')
        .trim()

    return plainText.length > 0
}

function displayValue(value: string | null | undefined): string {
    return value?.trim() || 'Not provided yet'
}

</script>

<template>
    <AppModal v-model:open="isOpen" title="Tour Preview" description="Review how your tour details will be presented."
        width="extra-large" dismissible>
        <div class="space-y-6">

            <!-- ================================== -->
            <!-- TOUR HEADER -->
            <!-- ================================== -->

            <section class="overflow-hidden rounded-xl border border-border bg-card">

                <!-- THUMBNAIL -->
                <div class="relative aspect-[16/7] w-full overflow-hidden bg-muted">
                    <img v-if="thumbnailPreview" :src="thumbnailPreview" alt="Tour thumbnail"
                        class="size-full object-cover" />

                    <div v-else
                        class="flex size-full flex-col items-center justify-center gap-2 bg-gradient-to-br from-muted to-muted/50 text-muted-foreground">
                        <ImageIcon class="size-10 opacity-40" />
                        <span class="text-xs">No thumbnail uploaded</span>
                    </div>

                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent" />

                    <div class="absolute inset-x-0 bottom-0 p-4 sm:p-6">
                        <div class="mb-2 flex flex-wrap gap-2">
                            <span
                                class="rounded-full bg-white/20 px-3 py-1 text-[11px] font-medium text-white backdrop-blur-md">
                                {{ displayValue(form.category) }}
                            </span>

                            <span
                                class="rounded-full bg-white/20 px-3 py-1 text-[11px] font-medium text-white backdrop-blur-md">
                                {{ displayValue(form.itinerary_type) }}
                            </span>
                        </div>

                        <h2 class="text-xl font-bold leading-tight text-white sm:text-3xl">
                            {{ displayValue(form.name) }}
                        </h2>

                        <div class="mt-3 flex items-center gap-2 text-xs text-white/90">
                            <Clock3 class="size-4" />
                            <span>{{ displayValue(form.duration) }} days</span>
                        </div>
                    </div>
                </div>

                <!-- TOUR BASIC DETAILS -->
                <div class="grid grid-cols-2 gap-3 p-4 sm:grid-cols-3 sm:p-5">

                    <div class="flex items-center gap-3 rounded-lg bg-muted/50 p-3">
                        <div class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-background">
                            <Clock3 class="size-4 text-primary" />
                        </div>

                        <div class="min-w-0">
                            <p class="text-[10px] uppercase tracking-wide text-muted-foreground">
                                Duration
                            </p>
                            <p class="truncate text-sm font-semibold">
                                {{ displayValue(form.duration) }} days
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 rounded-lg bg-muted/50 p-3">
                        <div class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-background">
                            <Tag class="size-4 text-primary" />
                        </div>

                        <div class="min-w-0">
                            <p class="text-[10px] uppercase tracking-wide text-muted-foreground">
                                Category
                            </p>
                            <p class="truncate text-sm font-semibold">
                                {{ displayValue(form.category) }}
                            </p>
                        </div>
                    </div>

                    <div class="col-span-2 flex items-center gap-3 rounded-lg bg-muted/50 p-3 sm:col-span-1">
                        <div class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-background">
                            <Map class="size-4 text-primary" />
                        </div>

                        <div class="min-w-0">
                            <p class="text-[10px] uppercase tracking-wide text-muted-foreground">
                                Itinerary Type
                            </p>
                            <p class="truncate text-sm font-semibold">
                                {{ displayValue(form.itinerary_type) }}
                            </p>
                        </div>
                    </div>

                </div>
            </section>

            <!-- ================================== -->
            <!-- DESCRIPTION -->
            <!-- ================================== -->

            <section class="space-y-3">
                <div class="flex items-center gap-2 border-b pb-2">
                    <FileText class="size-4 text-primary" />
                    <h3 class="text-sm font-bold uppercase tracking-wide">
                        About This Tour
                    </h3>
                </div>

                <p v-if="hasContent(form.description)"
                    class="whitespace-pre-line text-sm leading-7 text-muted-foreground">
                    {{ form.description }}
                </p>

                <p v-else class="text-sm italic text-muted-foreground">
                    Not provided yet
                </p>
            </section>

            <!-- ================================== -->
            <!-- HIGHLIGHTS -->
            <!-- ================================== -->

            <section class="space-y-3">
                <div class="flex items-center gap-2 border-b pb-2">
                    <Sparkles class="size-4 text-primary" />
                    <h3 class="text-sm font-bold uppercase tracking-wide">
                        Tour Highlights
                    </h3>
                </div>

                <div v-if="hasContent(form.highlights)" class="rich-content text-sm leading-7 text-muted-foreground"
                    v-html="form.highlights" />

                <p v-else class="text-sm italic text-muted-foreground">
                    No highlights added yet.
                </p>
            </section>

            <!-- ================================== -->
            <!-- INCLUSIONS & EXCLUSIONS -->
            <!-- ================================== -->

            <div class="grid gap-4 md:grid-cols-2">

                <!-- INCLUSIONS -->
                <section
                    class="rounded-xl border border-emerald-200 bg-emerald-50/40 p-4 dark:border-emerald-900 dark:bg-emerald-950/10">
                    <div class="mb-3 flex items-center gap-2">
                        <CheckCircle2 class="size-5 text-emerald-600" />
                        <h3 class="text-sm font-bold uppercase tracking-wide text-emerald-700 dark:text-emerald-400">
                            What's Included
                        </h3>
                    </div>

                    <div v-if="hasContent(form.inclusions)" class="rich-content text-sm leading-7 text-foreground"
                        v-html="form.inclusions" />

                    <p v-else class="text-sm italic text-muted-foreground">
                        No inclusions provided yet.
                    </p>
                </section>

                <!-- EXCLUSIONS -->
                <section
                    class="rounded-xl border border-rose-200 bg-rose-50/40 p-4 dark:border-rose-900 dark:bg-rose-950/10">
                    <div class="mb-3 flex items-center gap-2">
                        <XCircle class="size-5 text-rose-600" />
                        <h3 class="text-sm font-bold uppercase tracking-wide text-rose-700 dark:text-rose-400">
                            What's Not Included
                        </h3>
                    </div>

                    <div v-if="hasContent(form.exclusions)" class="rich-content text-sm leading-7 text-foreground"
                        v-html="form.exclusions" />

                    <p v-else class="text-sm italic text-muted-foreground">
                        No exclusions provided yet.
                    </p>
                </section>

            </div>

            <!-- ================================== -->
            <!-- POLICIES -->
            <!-- ================================== -->

            <section class="space-y-3">
                <div class="flex items-center gap-2 border-b pb-2">
                    <ShieldCheck class="size-4 text-primary" />
                    <h3 class="text-sm font-bold uppercase tracking-wide">
                        Terms & Conditions
                    </h3>
                </div>

                <div v-if="hasContent(form.policies)"
                    class="rich-content rounded-lg bg-muted/40 p-4 text-sm leading-7 text-muted-foreground"
                    v-html="form.policies" />

                <p v-else class="text-sm italic text-muted-foreground">
                    No terms and conditions provided yet.
                </p>
            </section>

            <!-- ================================== -->
            <!-- PREVIEW FOOTNOTE -->
            <!-- ================================== -->

            <div class="rounded-lg border border-dashed border-border bg-muted/30 p-3 text-center">
                <p class="text-xs text-muted-foreground">
                    This is a preview of your current tour form. Changes will be reflected here automatically.
                </p>
            </div>

        </div>
    </AppModal>
</template>

<style scoped>
.rich-content :deep(p) {
    margin-bottom: 0.5rem;
}

.rich-content :deep(ul) {
    margin: 0.5rem 0;
    padding-left: 1.5rem;
    list-style-type: disc;
}

.rich-content :deep(ol) {
    margin: 0.5rem 0;
    padding-left: 1.5rem;
    list-style-type: decimal;
}

.rich-content :deep(li) {
    padding-left: 0.25rem;
    margin-bottom: 0.25rem;
}

.rich-content :deep(strong) {
    font-weight: 600;
    color: var(--foreground);
}

.rich-content :deep(a) {
    color: var(--primary);
    text-decoration: underline;
}

.rich-content :deep(h1),
.rich-content :deep(h2),
.rich-content :deep(h3) {
    font-weight: 700;
    margin: 0.75rem 0 0.35rem;
}

.rich-content :deep(blockquote) {
    border-left: 3px solid var(--border);
    padding-left: 0.75rem;
    margin: 0.5rem 0;
}
</style>
