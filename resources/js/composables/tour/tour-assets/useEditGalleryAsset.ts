import { generateClientId } from '@/lib/utils'
import { AssetType, type ImageData, type MediaAsset } from '@/types/media'
import { computed, ref } from 'vue'

export function useEditGalleryAsset(gallery: MediaAsset[] | null = null) {

    const initialData = ref<ImageData[]>([])
    const images = ref<ImageData[]>(initialize(gallery))


    function initialize(gallery: MediaAsset[] | null){
        const data = (gallery ?? []).map((asset, index) => ({
            key: `existing-${asset.id}`,
            assetId: asset.id,
            name: asset.name,
            url: asset.url,
            type: AssetType.EXISTING,
            size: asset.size,
            sort_order: asset.sort_order ?? index,
        }))

        initialData.value.push( ...data)
        return data;
    }

    function addImages(files: File[]) {
        const uploaded = files.map((file) => ({
            key: `new-${generateClientId()}`,
            assetId: null,
            name: file.name,
            url: URL.createObjectURL(file),
            file,
            type: AssetType.NEW,
            size: file.size,
            sort_order: images.value.length,
        }))

        images.value.push(...uploaded)
    }

   function removeImage(key: string) {
        const index = images.value.findIndex(image => image.key === key)

        if (index === -1) return

        const [image] = images.value.splice(index, 1)

        if (image.type === 'new') {
            URL.revokeObjectURL(image.url)
        }

        updateSortOrder()
    }
    
    function updateSortOrder() {
        images.value = images.value.map((image, index) => ({
            ...image,
            sort_order: index,
        }))
    }


    const isDirty = computed(() => {
        return JSON.stringify(images.value) !== JSON.stringify(initialData.value)
    })
    
    return {
        images,
        isDirtyImages: isDirty,
        addImages,
        removeImage,
        updateSortOrder,
    }
}