import { CalendarCheck, Hotel, ImageIcon, LayoutDashboard, Map, MapPinned, Tags } from "@lucide/vue"
import { computed, ref } from "vue"

export type TourSection =
    | 'information'
    | 'assets'
    | 'itinerary'
    | 'hotels'
    | 'schedules'
    | 'destinations'
    | 'badges'


export const useTourViewSection = () => {

    
    const activeSection = ref<TourSection>('information')
    
    const sections = [
        {
            id: 'information',
            label: 'Information',
            description: 'Tour details and policies',
            icon: LayoutDashboard,
        },
        {
            id: 'assets',
            label: 'Assets',
            description: 'Images and video',
            icon: ImageIcon,
        },
        {
            id: 'itinerary',
            label: 'Itinerary',
            description: 'Daily tour activities',
            icon: Map,
        },
        {
            id: 'hotels',
            label: 'Hotels',
            description: 'Accommodation details',
            icon: Hotel,
        },
        {
            id: 'schedules',
            label: 'Schedules',
            description: 'Departure dates',
            icon: CalendarCheck,
        },
        {
            id: 'destinations',
            label: 'Destinations',
            description: 'Connected locations',
            icon: MapPinned,
        },
        {
            id: 'badges',
            label: 'Badges',
            description: 'Labels and classifications',
            icon: Tags,
        },
    ] as const
    
    const currentSection = computed(() =>
        sections.find(section => section.id === activeSection.value)!
    )

    return {
        sections,
        currentSection,
        activeSection,
    }
}
