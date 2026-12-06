<script setup lang="ts">
// import InputError from '@/components/InputError.vue';
import InputError from '@/components/InputError.vue';
import SelectMenu, { SelectOption } from '@/components/SelectMenu.vue';
import TiptapTextArea from '@/components/tiptap/TextArea.vue';
import { Input } from '@/components/ui/input';
import Textarea from '@/components/ui/textarea/Textarea.vue';
import { useOverviewForm } from '@/provider/form/tour/tour-overview-provider';


const categories: SelectOption[] = [
    {
        label: 'Outbound Tour',
        value: 'outbound',
    },
    {
        label: 'Inbound Tour',
        value: 'inbound',
    },
    {
        label: 'Domestic Tour',
        value: 'domestic',
    }
]

const daysDurations: SelectOption[] = Array.from({ length: 30 }, (_, index) => {
    const day = index + 1;
    return {
        label: `${day} Day${day === 1 ? '' : 's'}`,
        value: day.toString(),
    };
})


const itineraryTypes: SelectOption[] = [
    {
        label: 'Round Trip',
        value: 'round_trip',
    },
    {
        label: 'One Way',
        value: 'one_way',
    },
    {
        label: 'Tri City',
        value: 'tri_city',
    },
    {
        label: 'Multi City',
        value: 'multi_city',
    }
]


// ------
const provider = useOverviewForm()

const { form } = provider

</script>


<template>
    <div>
        <!-- TOUR OVERVIEW -->
        <div>
            <div class="uppercase text-md font-bold border-b-2 border-foreground w-full py-2">
                <span>Tour Overview</span>
            </div>

            <div class="flex flex-col gap-4 p-4">
                <!-- NAME -->
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-medium leading-6 text-gray-900">
                        Tour name <span class="text-red-600">*</span>
                    </label>

                    <Input id="name" v-model="form.name" :disabled="form.processing" name="name"
                        placeholder="Enter tour name" class="font-roboto text-sm" />

                    <InputError :message="form.errors.name" />
                </div>

                <!-- DESCRIPTION -->
                <div class="space-y-2">
                    <label for="description" class="block text-sm font-medium leading-6 text-gray-900">
                        Description <span class="text-red-600">*</span>
                    </label>

                    <Textarea id="description" v-model="form.description" :disabled="form.processing"
                        placeholder="Tell us about this tour..." name="description" :min-height="70" />

                    <InputError :message="form.errors.description" />
                </div>

                <!-- CATEGORY & DURATION -->
                <div class="flex items-start gap-4">
                    <div class="space-y-2 w-full">
                        <label for="category" class="block text-sm font-medium leading-6 text-gray-900">
                            Category <span class="text-red-600">*</span>
                        </label>

                        <SelectMenu id="category" v-model="form.category" :disabled="form.processing" name="category"
                            placeholder="Select category" :options="categories" class="font-roboto text-sm" />

                        <InputError :message="form.errors.category" />
                    </div>

                    <div class="space-y-2 w-full">
                        <label for="duration" class="block text-sm font-medium leading-6 text-gray-900">
                            Duration <span class="text-xs text-muted-foreground">(days)</span>
                            <span class="text-red-600">*</span>
                        </label>

                        <SelectMenu id="duration" v-model="form.duration" :disabled="form.processing" name="duration"
                            placeholder="Select duration" :options="daysDurations" class="font-roboto text-sm" />

                        <InputError :message="form.errors.duration" />
                    </div>
                </div>

                <!-- ITINERARY TYPE & BADGE -->
                <div class="flex items-start gap-4">
                    <div class="space-y-2 w-full">
                        <label for="itinerary_type" class="block text-sm font-medium leading-6 text-gray-900">
                            Itinerary Type <span class="text-red-600">*</span>
                        </label>

                        <SelectMenu id="itinerary_type" v-model="form.itinerary_type" :disabled="form.processing"
                            name="itinerary_type" placeholder="Select type" :options="itineraryTypes"
                            class="font-roboto text-sm" />

                        <InputError :message="form.errors.itinerary_type" />
                    </div>

                    <div class="space-y-2 w-full">
                        <label for="badge" class="block text-sm font-medium leading-6 text-gray-900">
                            Badge <span class="text-xs text-muted-foreground">(optional)</span>
                        </label>

                        <Input id="badge" v-model="form.badge" :disabled="form.processing" name="badge"
                            placeholder="e.g. Best Seller, Trending, etc." class="font-roboto text-sm" />

                        <InputError :message="form.errors.badge" />
                    </div>
                </div>


                <!-- HIGHLIGHTS -->
                <div class="space-y-2">
                    <label for="highlights" class="block text-sm font-medium leading-6 text-gray-900">
                        Highlights <span class="text-red-600">*</span>
                    </label>

                    <TiptapTextArea v-model="form.highlights" :disabled="form.processing"
                        placeholder="What are the featured destinations in this tour?" name="highlights" />

                    <InputError :message="form.errors.highlights" />
                </div>
            </div>
        </div>

        <!-- INCLUSIONS & POLICIES -->
        <div>
            <div class="uppercase text-md font-bold border-b-2 border-foreground w-full py-2">
                <span>INCLUSIONS & POLICIES</span>
            </div>

            <div class="flex flex-col gap-4 p-4">
                <!-- INCLUSIONS & EXCLUSIONS -->
                <div class="flex items-start gap-4">
                    <div class="space-y-2 w-full">
                        <label for="inclusions" class="block text-sm font-medium leading-6 text-gray-900">
                            Inclusions <span class="text-red-600">*</span>
                        </label>

                        <TiptapTextArea v-model="form.inclusions" :disabled="form.processing"
                            placeholder="What's included in this tour?" name="inclusions" class="font-roboto text-sm" />

                        <InputError :message="form.errors.inclusions" />
                    </div>

                    <div class="space-y-2 w-full">
                        <label for="exclusions" class="block text-sm font-medium leading-6 text-gray-900">
                            Exclusions <span class="text-xs text-muted-foreground">(optional)</span>
                        </label>

                        <TiptapTextArea v-model="form.exclusions" :disabled="form.processing"
                            placeholder="What's not included in this tour?" name="exclusions"
                            class="font-roboto text-sm" />

                        <InputError :message="form.errors.exclusions" />
                    </div>
                </div>

                <!-- TERMS & CONDITIONS -->
                <div class="space-y-2 w-full">
                    <label for="terms_and_conditions" class="block text-sm font-medium leading-6 text-gray-900">
                        Terms of Services <span class="text-red-600">*</span>
                    </label>

                    <TiptapTextArea v-model="form.terms_and_conditions" :disabled="form.processing"
                        placeholder="Enter tour terms and conditions..." name="terms_and_conditions"
                        class="font-roboto text-sm" />

                    <InputError :message="form.errors.terms_and_conditions" />
                </div>
            </div>
        </div>
    </div>
</template>
