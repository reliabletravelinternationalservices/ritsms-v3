export interface Overview {
    name: string,
    badge: string,
    description: string,
    highlights: string,
    terms_and_conditions: string,
    visibility: 'public' | 'private',
    state: 'draft' | 'published' | 'archived';
    inclusions: string,
    exclusions: string,
    category: string,
    duration: string,
    itinerary_type: string,
    booking_deadline?: string
}


export interface Itinerary {
    _id: string
    day_no: number
    title: string
    activities?: string
}



export interface TourWithRelationship {
    overview: Overview,
    itinerary?: Itinerary[],
}
