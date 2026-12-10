import api from "@/lib/api";
import { processAsFormData } from "@/lib/utils";
import { ApiResponse2 } from "@/types/api";
import { TourFormData } from "@/types/tour";

export const tourService = {
    async createTour(data: Record<string, any>): Promise<ApiResponse2<any>> {
        const formData = processAsFormData(data);
        
        const { data: response } = await api.post<ApiResponse2<any>>(
            route('api.v1.tours.store'),
            formData,
            {
                headers: {
                    'Content-Type': 'multipart/form-data',
                },
            },
        )

        return response;
    },

    async updateTour(id: number,data: Record<string, any>): Promise<ApiResponse2<TourFormData>> {
        const formData = processAsFormData(data);
        const { data: response } = await api.post<ApiResponse2<TourFormData>>(
            route('api.v1.tours.update', {tour: id}),
            formData,
            {
                headers: {
                    'Content-Type': 'multipart/form-data',
                },
            },
        )

        return response;
    },
}