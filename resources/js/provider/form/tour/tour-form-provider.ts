import { inject, type InjectionKey, type Ref } from 'vue'
import type { InertiaForm } from '@inertiajs/vue3'
import type { TourWithRelationship } from '@/types/form/tour'
import { ValidationErrors } from '@/types/response'

export interface TourFormProvider {
    form: InertiaForm<TourWithRelationship>
    validationErrors: Ref<ValidationErrors>
    setValidationErrors?: (errors: ValidationErrors) => void
    getValidationError?: (field: string) => string | undefined
    clearValidationErrors?: () => void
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