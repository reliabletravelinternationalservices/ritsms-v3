import { generateClientId } from '@/lib/utils'
import type { ImageData, MediaAsset } from '@/types/media'
import { reactive } from 'vue'

export function useEditGalleryAsset(gallery: MediaAsset[] | null = null) {
    const images = reactive<ImageData[]>(initialize(gallery))

    function initialize(gallery: MediaAsset[] | null){
        return (gallery ?? []).map((asset, index) => ({
            key: `existing-${asset.id}`,
            name: asset.name,
            url: asset.url,
            type: 'existing' as const,
            size: asset.size,
            sort_order: asset.sort_order ?? index,
        }))
    }

    function addImages(files: File[]) {
        const uploaded = files.map((file) => ({
            key: `new-${generateClientId()}`,
            name: file.name,
            url: URL.createObjectURL(file),
            file,
            type: 'new' as const,
            size: file.size,
            sort_order: images.length,
        }))

        images.push(...uploaded)
    }

   function removeImage(key: string) {
        const index = images.findIndex(image => image.key === key)

        if (index === -1) return

        const [image] = images.splice(index, 1)

        if (image.type === 'new') {
            URL.revokeObjectURL(image.url)
        }

        updateSortOrder()
    }
    
    function updateSortOrder() {
        images.forEach((image, index) => {
            image.sort_order = index
        })
    }

    return {
        images,
        addImages,
        removeImage,
        updateSortOrder,
    }
}