import { inject, type InjectionKey } from 'vue'
import type { InertiaForm } from '@inertiajs/vue3'
import type { Overview } from '@/types/form/tour'

export const OverviewFormKey: InjectionKey<InertiaForm<Overview>> =
    Symbol('TourOverviewForm')

export function useOverviewForm() {
    const form = inject(OverviewFormKey)

    if (!form) {
        throw new Error('Tour form was not provided.')
    }

    return form
}