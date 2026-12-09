
import { inject, type InjectionKey } from 'vue'
import type { Ref } from 'vue'

export const TOUR_SECTION = {
    OVERVIEW: 'Overview',
    INCLUSIONS_AND_EXCLUSIONS: 'Inclusion_and_Exclusion',
    POLICIES: 'policies',
    THUMBNAIL: 'thumbnail',
} as const

export type TourSection = typeof TOUR_SECTION[keyof typeof TOUR_SECTION]



export const TourSectionState: InjectionKey<{
    section: Ref<TourSection>
    setSection: (section: TourSection) => void
    isActive: (section: TourSection)=> boolean
}> = Symbol('TourSectionState')

export function useSectionState() {
    const state = inject(TourSectionState)

    if (!state) {
        throw new Error('Tour section state was not provided.')
    }

    return state
}
