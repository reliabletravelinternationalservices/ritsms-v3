import { DestinationLocation } from "./destination-location";
import { Media } from "./media";
export interface Destination {
    id: number;
    title: string;
    description: string;
    tag?: string;
    country: string;
    image?: Media;
}

export type DestinationWithLocations = Destination & {
    locations: DestinationLocation[];

}



export interface Destination2 {
    id: number;
    name: string;
    parent_id: number | null
}