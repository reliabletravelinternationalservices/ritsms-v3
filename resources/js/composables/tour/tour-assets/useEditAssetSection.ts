import { ref } from 'vue'


export const enum AssetSection {
    GALLERY = 'gallery',
    VIDEO = 'video'
}
export function useEditAssetSection() {


    const activeSection = ref(AssetSection.GALLERY)

    const isActive = (section: AssetSection) => activeSection.value === section

    const setSection = (section: AssetSection) => {
        activeSection.value = section
    }



    
    return {
        isActive,
        setSection,
    }
}