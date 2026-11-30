import { getImageUrl } from "@/lib/utils";
import { ImageProps } from "../home/types";


export const SECTION_DELAYS = Object.freeze({
    rating: 0.05,
    about: 0.10, 
    video: 0.15,
    partner: 0.20,  
    offer: 0.25,
    inquiry: 0.30,
    social: 0.35,
    faq: 0.40, 
});

export const AGENCY_RATING_IMAGE = getImageUrl('assets/others/rits_fam.webp');

export const CLIENT_IMAGES: ImageProps[] = Array.from(
    { length: 15 },
    (_, index) => ({
        id: index + 1,
        alt: `Reliable International Client Travel Pictures`,
        src: getImageUrl(`assets/clients/client_${index + 1}.webp`),
    })
);
