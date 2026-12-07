import { tourService } from '@/services/tourService';
import { Overview as OverviewFormData, TourWithRelationship } from '@/types/form/tour';
import { Response, ValidationErrors } from '@/types/response';
import { Tour, TourWithRelationshipTables } from '@/types/tour';
import { router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { toast } from 'vue-sonner';
import axios from 'axios';



export const useTourForm = () => {

    // =============================================
    // OVERVIEW FORM
    const form = useForm<TourWithRelationship>({
        overview: {
            name: '',
            badge: '',
            description: '',
            highlights: '',
            terms_and_conditions: '',
            visibility: '',
            state: '',
            inclusions: '',
            exclusions: '',
            category: '',
            duration: '',
            itinerary_type: '',
            booking_deadline: '',
        },
        itineraryBatch: undefined
    })

    const validationErrors = ref<ValidationErrors>({})
    const isSaving = ref(false);




    // =============================================
    function setValidationErrors(errors: ValidationErrors) {
        validationErrors.value = errors
    }

    function getValidationError(field: string): string | undefined {
        return validationErrors.value[field]?.[0]
    }

    function clearValidationErrors() {
        validationErrors.value = {}
    }


    // =============================================
    // CREATE DRAFT TOUR
    async function createDraftTour() {
        if (isSaving.value || !form.isDirty) return

        isSaving.value = true
        clearValidationErrors()

        try {
            const result = await create(form.data())

            if (result.success) {
                toast.success('Tour created as a draft.')

                router.visit(route('admin.tours.edit.index', {
                    tour: result.data!.id,
                }))

                return
            }

            const error = result.error

            if (axios.isAxiosError(error) && error.response?.status === 422) {
                toast.error('Please check the form for errors.')
                setValidationErrors(error.response.data.errors)
            } else {
                toast.error('Something went wrong. Please try again.')
            }
        } finally {
            isSaving.value = false
        }
    }





    // SERVICE ASYNC METHODS
    async function create (data: TourWithRelationship) {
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
        validationErrors,
        isSaving,
        setValidationErrors,
        getValidationError,
        clearValidationErrors,
        createDraftTour,
    };
};