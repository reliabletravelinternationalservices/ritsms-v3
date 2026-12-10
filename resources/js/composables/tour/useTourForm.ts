import { tourService } from '@/services/tourService';
import { TourForm } from '@/types/form/tour';
import { Response } from '@/types/response';
import { Tour, TourFormData } from '@/types/tour';
import { useForm } from '@inertiajs/vue3';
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
        existing_thumbnail: '',
        remove_thumbnail: false,
    })
    
    const isSaving = ref(false);
    const isPreview = ref(false);

    // FILL OVERVIEW FORM
    const fill = (tour: TourFormData) => {

        const data: TourForm = {
            name: tour.name,
            description: tour.description ?? '',
            highlights: tour.highlights ?? '',
            policies: tour.terms_and_conditions ?? '',
            inclusions: tour.inclusions ?? '',
            exclusions: tour.exclusions ?? '',
            category: tour.category ?? '',
            duration: tour.duration ? String(tour.duration) : '',
            itinerary_type: tour.itinerary_type ?? '',
            thumbnail: null,
            existing_thumbnail: tour.existing_thumbnail?? '',
            remove_thumbnail: false,
        }

        form.defaults(data)
        form.reset()
        form.clearErrors()
    }



    const openPreview = () =>{
        isPreview.value = true
    }



    // =============================================
    // SAVE DRAFT TOUR
    async function saveTour() {
        if (isSaving.value || !form.isDirty) return

        isSaving.value = true

        try {
            const result = await create(form.data())

            if (result.success) {
                toast.success('Tour created as a draft.')
                form.reset();
                form.clearErrors();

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



     // =============================================
    // SAVE DRAFT TOUR
    async function editTour(id: number) {
        if (isSaving.value || !form.isDirty) return

        isSaving.value = true

        try {
            const result = await update(id, form.data())

            if (result.success) {
                toast.success('Tour is updated.')

                if(result.data){
                    fill(result.data)
                }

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

    async function update (id: number, data: Record<string, any>) {
        try {
            const response = await tourService.updateTour(id, data)
            const result: Response<TourFormData> = {
                success: true,
                data: response.data
            }

            return result

        } catch (error: unknown) {
            const result: Response<TourFormData> = {
                success: false,
                error: error
            }

            return result
        }
    }



    return { 
        form,
        isSaving,
        fill,
        saveTour,
        editTour,
        isPreview,
        openPreview,
    };
};