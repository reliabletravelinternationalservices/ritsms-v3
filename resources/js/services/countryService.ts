import api from '@/lib/api'
import type { ApiResponse } from '@/types/api'
import type { CountryFilter, CountryWithLocations } from '@/types/country'

export const countryService = {
    async getCountry(filters: CountryFilter = {}): Promise<ApiResponse<CountryWithLocations[]>> {
        const { data } = await api.get<ApiResponse<CountryWithLocations[]>>(route('public.countries'), {
            params: filters
        })
        return data
    },


}




