import { tourService } from '@/services/tourService';
import { TourForm } from '@/types/form/tour';
import { Response } from '@/types/response';
import { Tour } from '@/types/tour';
import { router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { toast } from 'vue-sonner';
import axios from 'axios';



export const useTourForm = () => {

    // =============================================
    // OVERVIEW FORM
    const form = useForm<TourForm>({
        name: '',
        duration: '',
        description: '',
        category: '',
        itinerary_type: '',
        highlights: '',
        inclusions: '',
        exclusions: '',
        policies: '',
        thumbnail: null,
        existing_thumbnail: null,
        remove_thumbnail: false,
    })
    
    const isSaving = ref(false);
    const isPreview = ref(false);

    // FILL OVERVIEW FORM
    // const fill = (tour: TourWithRelationshipTables) => {
    //     const data: OverviewFormData = {
    //         name: tour.name,
    //         badge: tour.badge ?? '',
    //         description: tour.description ?? '',
    //         highlights: tour.highlights ?? '',
    //         terms_and_conditions: tour.terms_and_conditions ?? '',
    //         visibility: tour.visibility,
    //         state: tour.state,
    //         inclusions: tour.inclusions ?? '',
    //         exclusions: tour.exclusions ?? '',
    //         category: tour.category ?? '',
    //         duration: tour.duration ? String(tour.duration) : '',
    //         itinerary_type: tour.itinerary_type ?? '',
    //         booking_deadline: tour.booking_deadline ?? '',
    //     }

    //     form.defaults({
    //         overview: data,
    //         itineraryBatch: undefined
    //     })

    //     form.reset()
    //     form.clearErrors()
    // }



    const openPreview = () =>{
        isPreview.value = true
    }


    const processData = (data: TourForm)=>{
        console.log(data.thumbnail instanceof File) // true
        return {
            name: data.name,
            duration: parseInt(data.duration),
            description: data.description,
            category: data.category,
            itinerary_type: data.itinerary_type,
            highlights: data.highlights,
            inclusions: data.inclusions,
            exclusions: data.exclusions,
            policies: data.policies,
            thumbnail: data.thumbnail,
            remove_thumbnail: data.remove_thumbnail,
        }
    }

    // =============================================
    // SAVE DRAFT TOUR
    async function saveTour() {
        if (isSaving.value || !form.isDirty) return

        isSaving.value = true

        try {
            const result = await create(processData(form.data()))

            if (result.success) {
                toast.success('Tour created as a draft.')

                router.visit(route('admin.tours'))

                return
            }

            const error = result.error

            if (axios.isAxiosError(error) && error.response?.status === 422) {
                toast.error('Please check the form for errors.')
            } else {
                toast.error('Something went wrong. Please try again.')
            }
        } finally {
            isSaving.value = false
        }
    }





    // SERVICE ASYNC METHODS
    async function create (data: Record<string, any>) {
        try {
            const response = await tourService.createTour(data)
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
        saveTour,
        isPreview,
        openPreview,
    };
};