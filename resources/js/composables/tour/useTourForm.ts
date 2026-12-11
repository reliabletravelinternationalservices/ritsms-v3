import { TourForm } from '@/types/form/tour';
import { TourFormData } from '@/types/tour';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { toast } from 'vue-sonner';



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
    function saveTour() {
        if (form.processing || !form.isDirty) return

        form.post(route('admin.tours.create.store'), {
            onSuccess: () => {
                toast.success('Tour created as a draft.')
                form.reset()
                form.clearErrors()
            },
            onError: () => {
                toast.error('Please check the form for errors.')
            },
        })
    }

    function editTour(id: number) {
        if (form.processing || !form.isDirty) return

        form.post(route('admin.tours.edit.update', {tour: id}), {
            forceFormData: true,
            onSuccess: () => {
                toast.success('Tour is updated.')
            },
            onError: () => {
                toast.error('Please check the form for errors.')
            },
        })
    }


    return { 
        form,
        fill,
        saveTour,
        editTour,
        isPreview,
        openPreview,
    };
};