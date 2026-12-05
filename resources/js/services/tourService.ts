import api from "@/lib/api";
import { ApiResponse2 } from "@/types/api";
import { Overview } from "@/types/form/tour";
import { Tour } from "@/types/tour";

export const tourService = {
    async createTourOverview(form: Overview): Promise<ApiResponse2<Tour>> {
        const { data: response } = await api.post<ApiResponse2<Tour>>(route('api.v1.tours.store'), {
            ...form,
        })
        return response;
    },
}