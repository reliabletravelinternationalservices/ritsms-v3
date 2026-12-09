<script setup lang="ts">
import InputError from '@/components/InputError.vue'
import TiptapTextArea from '@/components/tiptap/TextArea.vue'
import { useTourFormProvider } from '@/provider/form/tour/tour-form-provider'
import Label from '../../Label.vue'


const { form } = useTourFormProvider()
</script>

<template>
    <!-- INCLUSIONS & POLICIES -->
    <section class="space-y-2">
        <div class="w-full border-b-2 border-foreground py-2 text-md font-bold uppercase">
            <span>Inclusions & Exclusions</span>
        </div>

        <div class="flex flex-col gap-4 p-4 bg-zinc-100 rounded-md">
            <!-- INCLUSIONS & EXCLUSIONS -->
            <div class="flex items-start gap-4">
                <div class="w-full space-y-1">
                    <Label for="inclusions" title="Inclusion" />
                    <TiptapTextArea v-model="form.inclusions" :disabled="form.processing"
                        placeholder="What's included in this tour?" name="inclusions" class="font-roboto text-sm" />

                    <InputError :message="form.errors.inclusions" />
                </div>

                <div class="w-full space-y-1">
                    <Label for="exclusions" title="Exclusion" />

                    <TiptapTextArea v-model="form.exclusions" :disabled="form.processing"
                        placeholder="What's not included in this tour?" name="exclusions" class="font-roboto text-sm" />

                    <InputError :message="form.errors.exclusions" />
                </div>
            </div>
        </div>
    </section>

</template>