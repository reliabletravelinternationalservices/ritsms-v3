import api from "@/lib/api";
import { ApiResponseWithPagination } from "@/types/api";
import { Destination2 } from "@/types/destination";

export interface Filters {
    search?: string
    per_page?: number
}
export const destinationService = {
    async searchDestinations(params: Filters, signal?: AbortSignal ): Promise<ApiResponseWithPagination<Destination2[]>> {
        const { data: response } = await api.get<ApiResponseWithPagination<Destination2[]>>(route('api.v1.destinations.search'),
        {
            params: params,
            signal:signal
        })
        return response;
    },
}