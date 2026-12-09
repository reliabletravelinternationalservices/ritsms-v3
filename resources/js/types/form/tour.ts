
export interface Overview {
    name: string,
    badge?: string,
    description?: string,
    highlights?: string,
    terms_and_conditions?: string,
    visibility?: string,
    state?: string;
    inclusions?: string,
    exclusions?: string,
    category?: string,
    duration?: string,
    itinerary_type?: string,
    booking_deadline?: string
}


export interface Itinerary {
    _id: string
    day_no: number
    title: string
    activities?: string
}


export interface ItineraryBatch{
    title: string
    itinerary: Itinerary[]
}

export interface SelectedDestination {
    id: number
    name: string
    parent_id: number | null 
}


export interface Schedules {
    price: string
    discount_price: string
    departure_date: string
    return_date: string
    min_pax: string
    max_pax: string

}


export interface TourWithRelationship {
    overview: Overview,
    itineraryBatch: ItineraryBatch[]
    destinations: SelectedDestination[],
}



export interface TourForm {
    name: string
    duration: string
    description: string
    category: string
    itinerary_type: string
    highlights: string
    inclusions: string
    exclusions: string
    policies: string
    thumbnail: File | null
    existing_thumbnail: string | null
    remove_thumbnail: boolean
}