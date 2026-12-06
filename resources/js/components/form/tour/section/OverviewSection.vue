<script setup lang="ts">
import InputError from '@/components/InputError.vue'
import SelectMenu, { SelectOption } from '@/components/SelectMenu.vue'
import TiptapTextArea from '@/components/tiptap/TextArea.vue'
import { Input } from '@/components/ui/input'
import Textarea from '@/components/ui/textarea/Textarea.vue'
import { useTourFormProvider } from '@/provider/form/tour/tour-form-provider'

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

const { form, getValidationError } = useTourFormProvider()
</script>

<template>
    <div>
        <!-- TOUR OVERVIEW -->
        <section>
            <div class="w-full border-b-2 border-foreground py-2 text-md font-bold uppercase">
                <span>Tour Overview</span>
            </div>

            <div class="flex flex-col gap-4 p-4">
                <!-- NAME -->
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-medium leading-6 text-gray-900">
                        Tour name <span class="text-red-600">*</span>
                    </label>

                    <Input id="name" v-model="form.overview.name" :disabled="form.processing" name="name"
                        placeholder="Enter tour name" class="font-roboto text-sm" />

                    <InputError :message="getValidationError('overview.name')" />
                </div>

                <!-- DESCRIPTION -->
                <div class="space-y-2">
                    <label for="description" class="block text-sm font-medium leading-6 text-gray-900">
                        Description <span class="text-red-600">*</span>
                    </label>

                    <Textarea id="description" v-model="form.overview.description" :disabled="form.processing"
                        placeholder="Tell us about this tour..." name="description" :min-height="70" />

                    <InputError :message="getValidationError('overview.description')" />
                </div>

                <!-- CATEGORY & DURATION -->
                <div class="flex items-start gap-4">
                    <div class="w-full space-y-2">
                        <label for="category" class="block text-sm font-medium leading-6 text-gray-900">
                            Category <span class="text-red-600">*</span>
                        </label>

                        <SelectMenu id="category" v-model="form.overview.category" :disabled="form.processing"
                            name="category" placeholder="Select category" :options="categories"
                            class="font-roboto text-sm" />

                        <InputError :message="getValidationError('overview.category')" />
                    </div>

                    <div class="w-full space-y-2">
                        <label for="duration" class="block text-sm font-medium leading-6 text-gray-900">
                            Duration <span class="text-xs text-muted-foreground">(days)</span>
                            <span class="text-red-600">*</span>
                        </label>

                        <SelectMenu id="duration" v-model="form.overview.duration" :disabled="form.processing"
                            name="duration" placeholder="Select duration" :options="daysDurations"
                            class="font-roboto text-sm" />

                        <InputError :message="getValidationError('overview.duration')" />
                    </div>
                </div>

                <!-- ITINERARY TYPE & BADGE -->
                <div class="flex items-start gap-4">
                    <div class="w-full space-y-2">
                        <label for="itinerary_type" class="block text-sm font-medium leading-6 text-gray-900">
                            Itinerary Type <span class="text-red-600">*</span>
                        </label>

                        <SelectMenu id="itinerary_type" v-model="form.overview.itinerary_type"
                            :disabled="form.processing" name="itinerary_type" placeholder="Select type"
                            :options="itineraryTypes" class="font-roboto text-sm" />

                        <InputError :message="getValidationError('overview.itinerary_type')" />
                    </div>

                    <div class="w-full space-y-2">
                        <label for="badge" class="block text-sm font-medium leading-6 text-gray-900">
                            Badge <span class="text-xs text-muted-foreground">(optional)</span>
                        </label>

                        <Input id="badge" v-model="form.overview.badge" :disabled="form.processing" name="badge"
                            placeholder="e.g. Best Seller, Trending, etc." class="font-roboto text-sm" />

                        <InputError :message="getValidationError('overview.badge')" />
                    </div>
                </div>

                <!-- HIGHLIGHTS -->
                <div class="space-y-2">
                    <label for="highlights" class="block text-sm font-medium leading-6 text-gray-900">
                        Highlights <span class="text-red-600">*</span>
                    </label>

                    <TiptapTextArea v-model="form.overview.highlights" :disabled="form.processing"
                        placeholder="What are the featured destinations in this tour?" name="highlights" />

                    <InputError :message="getValidationError('overview.highlights')" />
                </div>
            </div>
        </section>

        <!-- INCLUSIONS & POLICIES -->
        <section>
            <div class="w-full border-b-2 border-foreground py-2 text-md font-bold uppercase">
                <span>Inclusions & Policies</span>
            </div>

            <div class="flex flex-col gap-4 p-4">
                <!-- INCLUSIONS & EXCLUSIONS -->
                <div class="flex items-start gap-4">
                    <div class="w-full space-y-2">
                        <label for="inclusions" class="block text-sm font-medium leading-6 text-gray-900">
                            Inclusions <span class="text-red-600">*</span>
                        </label>

                        <TiptapTextArea v-model="form.overview.inclusions" :disabled="form.processing"
                            placeholder="What's included in this tour?" name="inclusions" class="font-roboto text-sm" />

                        <InputError :message="getValidationError('overview.inclusions')" />
                    </div>

                    <div class="w-full space-y-2">
                        <label for="exclusions" class="block text-sm font-medium leading-6 text-gray-900">
                            Exclusions <span class="text-xs text-muted-foreground">(optional)</span>
                        </label>

                        <TiptapTextArea v-model="form.overview.exclusions" :disabled="form.processing"
                            placeholder="What's not included in this tour?" name="exclusions"
                            class="font-roboto text-sm" />

                        <InputError :message="getValidationError('overview.exclusions')" />
                    </div>
                </div>

                <!-- TERMS & CONDITIONS -->
                <div class="w-full space-y-2">
                    <label for="terms_and_conditions" class="block text-sm font-medium leading-6 text-gray-900">
                        Terms of Services <span class="text-red-600">*</span>
                    </label>

                    <TiptapTextArea v-model="form.overview.terms_and_conditions" :disabled="form.processing"
                        placeholder="Enter tour terms and conditions..." name="terms_and_conditions"
                        class="font-roboto text-sm" />

                    <InputError :message="getValidationError('overview.terms_and_conditions')" />
                </div>
            </div>
        </section>
    </div>
</template>