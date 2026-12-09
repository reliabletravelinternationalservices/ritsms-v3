import { inject, type InjectionKey } from 'vue'
import type { InertiaForm } from '@inertiajs/vue3'
import type { TourForm } from '@/types/form/tour'

export interface TourFormProvider {
    form: InertiaForm<TourForm>
}

export const TourFormKey: InjectionKey<TourFormProvider> =
    Symbol('TourForm')

export function useTourFormProvider() {
    const provider = inject(TourFormKey)

    if (!provider) {
        throw new Error('Tour form was not provided.')
    }

    return provider
}