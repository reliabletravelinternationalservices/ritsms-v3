import { tourService } from '@/services/tourService';
import { Overview } from '@/types/form/tour';
import { router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { toast } from 'vue-sonner';
import axios from 'axios';
import { Tour } from '@/types/tour';


interface Response<T> {
    success: boolean
    error?: unknown
    data?:  T
}

export const useCreateTour = () => {

    const form = useForm<Overview>({
        name: '',
        badge: '',
        description: '',
        highlights: '',
        terms_and_conditions: '',
        visibility: 'private',
        state: 'draft',
        inclusions: '',
        exclusions: '',
        category: '',
        duration: '',
        itinerary_type: '',
        booking_deadline: '',
    })

    const isSaving = ref(false)


    // CREATE DRAFT TOUR

    const createDraftTour = async() => {
        if (isSaving.value || !form.isDirty) return

        isSaving.value = true
        form.clearErrors()

        const result = await create(form.data())

        if(result.success){
            const tour = result!.data!
            toast.success('Tour created as a draft.')
            router.visit(route('admin.tours.edit.index', {
                tour: tour.id,
            }))
            isSaving.value=false
            return;
        }

        const error = result.error

        if (axios.isAxiosError(error) && error.response?.status === 422) {
            toast.error('Please check the form for errors.')

            const errors = error.response.data.errors as Record<string, string[]>
            Object.entries(errors).forEach(([field, messages]) => {
                form.setError(field as keyof Overview, messages[0])
            })
        } else {
            toast.error('Something went wrong, Please try again.')
        }
        isSaving.value = false
        return;
    }





    // SERVICE ASYNC METHODS
    async function create (data: Overview) {
        try {
            const response = await tourService.createTourOverview(data)
            const result: Response<Tour> = {
                success: true,
                data: response.data
            }

            return result

        } catch (error: unknown) {
            const result: Response<Tour> = {
                success: false,
                error: error
            }

            return result
        }
    }



    return { 
        form,
        isSaving,
        createDraftTour,
    };
};