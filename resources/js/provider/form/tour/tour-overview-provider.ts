import { inject, type InjectionKey } from 'vue'
import type { InertiaForm } from '@inertiajs/vue3'
import type { Overview } from '@/types/form/tour'

export interface OverviewFormProvider {
    form: InertiaForm<Overview>
    fill?: () => void
}

export const OverviewFormKey: InjectionKey<OverviewFormProvider> =
    Symbol('TourOverviewForm')

export function useOverviewForm() {
    const provider = inject(OverviewFormKey)

    if (!provider) {
        throw new Error('Tour overview form was not provided.')
    }

    return provider
}