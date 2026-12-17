<script setup lang="ts">
import { Hotel } from '@lucide/vue';
import TextArea from '../tiptap/TextArea.vue';
import Label from '../form/Label.vue';


const contents = defineModel<string | undefined>({
    required: true
})

</script>

<template>
    <section class="space-y-4">

        <div class="flex items-start gap-3">
            <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                <Hotel class="size-5" />
            </div>

            <div class="min-w-0">
                <h2 class="text-base font-semibold">
                    Hotel Information
                </h2>

                <p class="text-xs leading-relaxed text-muted-foreground">
                    Provide the list of hotels and their
                    accommodation details included in this tour.
                </p>
            </div>
        </div>

        <!-- Description -->
        <div class="space-y-2">
            <Label title="Hotel List and Details" required />

            <TextArea v-model="contents"
                placeholder="Enter hotel names, locations, room types, and accommodation details..." class="text-sm" />

            <div class="flex items-center justify-between gap-2">
                <p class="text-xs text-muted-foreground">
                    You can include multiple hotels in one description.
                </p>

                <span class="shrink-0 text-xs text-muted-foreground">
                    Rich text editor
                </span>
            </div>
        </div>

    </section>
</template>