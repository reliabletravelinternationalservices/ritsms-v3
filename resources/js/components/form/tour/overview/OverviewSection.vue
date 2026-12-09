<script setup lang="ts">
import InputError from '@/components/InputError.vue'
import SelectMenu, { SelectOption } from '@/components/SelectMenu.vue'
import TiptapTextArea from '@/components/tiptap/TextArea.vue'
import { Input } from '@/components/ui/input'
import Textarea from '@/components/ui/textarea/Textarea.vue'
import { useTourFormProvider } from '@/provider/form/tour/tour-form-provider'
import Label from '@/components/form/Label.vue'

const categories: SelectOption[] = [
    { label: 'Outbound Tour', value: 'outbound' },
    { label: 'Inbound Tour', value: 'inbound' },
    { label: 'Domestic Tour', value: 'domestic' },
]

const daysDurations: SelectOption[] = Array.from({ length: 30 }, (_, index) => {
    const day = index + 1

    return {
        label: `${day} Day${day === 1 ? '' : 's'}`,
        value: day.toString(),
    }
})

const itineraryTypes: SelectOption[] = [
    { label: 'Round Trip', value: 'round_trip' },
    { label: 'One Way', value: 'one_way' },
    { label: 'Tri City', value: 'tri_city' },
    { label: 'Multi City', value: 'multi_city' },
]

const { form } = useTourFormProvider()
</script>

<template>
    <section class="space-y-2">
        <div class="w-full border-b-2 border-foreground py-2 text-md font-bold uppercase">
            <span>Tour Overview</span>
        </div>

        <div class="flex flex-col gap-4 p-4 bg-zinc-100 rounded-md">
            <!-- NAME -->
            <div class="flex items-start gap-4">
                <div class="space-y-1 w-full">
                    <Label for="name" title="Tour name" required />

                    <Input id="name" v-model="form.name" :disabled="form.processing" name="name"
                        placeholder="Enter tour name" class="font-roboto text-sm" />

                    <InputError :message="form.errors.name" />
                </div>

                <div class="w-full space-y-1">
                    <Label for="duration" title="Duration" />

                    <SelectMenu id="duration" v-model="form.duration" :disabled="form.processing" name="duration"
                        placeholder="Select duration" :options="daysDurations" class="font-roboto text-sm" />

                    <InputError :message="form.errors.duration" />
                </div>
            </div>

            <!-- DESCRIPTION -->
            <div class="space-y-1">
                <Label for="description" title="Description" />
                <Textarea id="description" v-model="form.description" :disabled="form.processing"
                    placeholder="Tell us about this tour..." name="description" :min-height="70" />

                <InputError :message="form.errors.description" />
            </div>

            <!-- CATEGORY & DURATION -->
            <div class="flex items-start gap-4">
                <div class="w-full space-y-1">
                    <Label for="category" title="Category" />

                    <SelectMenu id="category" v-model="form.category" :disabled="form.processing" name="category"
                        placeholder="Select category" :options="categories" class="font-roboto text-sm" />

                    <InputError :message="form.errors.category" />
                </div>

                <div class="w-full space-y-1">
                    <Label for="itinerary_type" title="Itinerary Type" />

                    <SelectMenu id="itinerary_type" v-model="form.itinerary_type" :disabled="form.processing"
                        name="itinerary_type" placeholder="Select type" :options="itineraryTypes"
                        class="font-roboto text-sm" />

                    <InputError :message="form.errors.itinerary_type" />
                </div>
            </div>


            <!-- HIGHLIGHTS -->
            <div class="space-y-1">
                <Label for="highlights" title="Highlights" />

                <TiptapTextArea v-model="form.highlights" :disabled="form.processing"
                    placeholder="What are the featured destinations in this tour?" name="highlights" />

                <InputError :message="form.errors.highlights" />
            </div>
        </div>
    </section>
</template>