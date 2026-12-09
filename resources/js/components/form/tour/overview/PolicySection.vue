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
            <span>Terms and Conditions</span>
        </div>

        <div class="flex flex-col gap-4 p-4 bg-zinc-100 rounded-md">
            <!-- TERMS & CONDITIONS -->
            <div class="w-full space-y-1">
                <Label for="terms_and_conditions" title="Terms and Condition" optional />
                <TiptapTextArea v-model="form.policies" :disabled="form.processing"
                    placeholder="Enter tour terms and conditions..." name="terms_and_conditions"
                    class="font-roboto text-sm" />

                <InputError :message="form.errors.policies" />
            </div>
        </div>
    </section>

</template>