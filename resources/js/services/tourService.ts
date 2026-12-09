import api from "@/lib/api";
import { ApiResponse2 } from "@/types/api";
import { Tour } from "@/types/tour";

export const tourService = {
    async createTour(form: Record<string, any>): Promise<ApiResponse2<Tour>> {
        const { data: response } = await api.post<ApiResponse2<Tour>>(route('api.v1.tours.store'), {
            ...form,
        })
        return response;
    },
}