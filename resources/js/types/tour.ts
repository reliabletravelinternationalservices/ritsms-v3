import { Country } from "./country-v2";
import { MediaAsset } from "./media";
import { Media } from "./media-v2";

export type TourState = 'draft' | 'published' | 'archived';

export type TourCategory = 'domestic' | 'inbound' | 'outbound';

export type TourItineraryType =
    | 'round_trip'
    | 'tri_city'
    | 'multi_city'
    | 'one_way';

export type TourType = 'regular' | 'private' | 'custom' | 'group';
export type TourVisibility = 'public' | 'private';
export type TourViewStatus = 'draft' | 'public' | 'private'


export interface Tour {
    id: number;
    code: string;
    slug: string;
    name: string;
    state: TourState;
    visibility: TourVisibility;

    badge: string | null;    
    description: string | null;
    category: TourCategory| null;
    itinerary_type: TourItineraryType| null;
    tour_type: TourType | null;
    duration: number | null;
    highlights: string | null;
    inclusions: string | null;
    exclusions: string | null;
    terms_and_conditions: string | null;
    booking_deadline: string | null;
    notes: string | null;
    thumbnail: Thumbnail | null
    
    deleted_at?: string | null;
    created_at?: string | null;
    updated_at?: string | null;
}

export interface Thumbnail {
    id: number
    uuid: string
    file_name: string
    original_name: string
    mime_type: string
    size: number
    url: string | null
    alt_text: string | null
    width: number | null
    height: number | null
}

export interface Itinerary {
    id: number;
    tour_id: number;
    day_no: number;
    title: string;
    activities: string;
    deleted_at?: string | null;
    created_at?: string | null;
    updated_at?: string | null;
}


export interface Route {
    id: number;
    tour_id: number;
    departure_country_id: number;
    destination_country_id: number;
    departure_city: string;
    destination_city: string;
    departure_country: Country;
    destination_country: Country;
    sequence: number;
    deleted_at?: string | null;
    created_at?: string | null;
    updated_at?: string | null;
}

export interface Hotel {
    id: number;
    tour_id: number;
    name:  string;
    rate: number;
    link?: string | null
}

export interface Departure {
    id: number;
    tour_id:number;
    base_price: number;
    discounted_price?: number | null;
    min_pax: number;
    max_pax?: number | null;
    departure_date: string
    return_date: string;
    departure_time?: string
    return_time?: string;
    airline_name: string;
    departure_flight_no: string;
    return_flight_no: string;
    is_active: boolean;
}

export type TourWithRelationshipTables = Tour & {
    itineraries: Itinerary[];
    routes:  Route[];
    hotels:  Hotel[];
    departures: Departure[];
    media: Media[]
};


export type TourWithDepartures = Tour & {
    departures: Departure[];
}


export type TourWithMedia = Tour & {
    media: Media[]
}




export interface TourFormData {
    id: number
    name: string
    duration: number | null
    description: string | null
    category: string | null
    itinerary_type: string | null
    highlights: string | null
    inclusions: string | null
    exclusions: string | null
    terms_and_conditions: string | null
    booking_deadline: string | null
    existing_thumbnail: string | null
}




// table

export interface TourTableData {
    id: number;
    code: string;
    name: string;
    state: TourState;
    visibility: TourVisibility;
    description: string | null;
    category: TourCategory| null;
    itinerary_type: TourItineraryType| null;
    tour_type: TourType | null;
    duration: number | null;
    booking_deadline: string | null;
    thumbnail: TourTableThumbnail | null
}

export interface TourTableThumbnail {
    file_name: string
    url: string
    alt_text: string | null
}

export interface TourThumbnail {
    file_name: string
    url: string
    alt_text: string | null
}




export interface TourViewData {
    id: number,
    code: string
    name: string
    status: TourViewStatus
    description: string | null
    thumbnail: TourThumbnail | null
    category: string | null
    tour_type: TourType | null
    duration: number | null
    itinerary_type: string | null
    highlights: string | null
    inclusions: string | null
    exclusions: string | null
    terms_and_conditions: string | null
    booking_deadline: string | null
    notes: string | null

    // relationship
    itinerary: TourViewItinerary[]  | null;

    galleryAsset: MediaAsset[] | null;

    videoAsset: MediaAsset | null

    created_at?: string | null;
    updated_at?: string | null;
}



export interface TourViewItinerary {
    id: number
    day_no: number
    title: string
    activities: string | null
}

