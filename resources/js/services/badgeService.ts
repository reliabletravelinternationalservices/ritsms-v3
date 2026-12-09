import api from "@/lib/api";
import { ApiResponseWithPagination } from "@/types/api";
import { Badge } from "@/types/badge";

export interface Filters {
    search?: string
    per_page?: number
}
export const badgeService = {
    async searchBadges(params: Filters, signal?: AbortSignal ): Promise<ApiResponseWithPagination<Badge[]>> {
        const { data: response } = await api.get<ApiResponseWithPagination<Badge[]>>(route('api.v1.badges.search'),
        {
            params: params,
            signal:signal
        })
        return response;
    },
}