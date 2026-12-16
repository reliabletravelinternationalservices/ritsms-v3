
import { generateClientId } from '@/lib/utils'
import { AssetType, type ImageData, type MediaAsset } from '@/types/media'
import { computed } from 'vue'
import { ref } from 'vue'

export function useEditVideoAsset(videoAsset: MediaAsset | null = null) {
    const initialData = ref<ImageData | undefined>(undefined)
    const video = ref<ImageData | undefined>(initialize(videoAsset))
    const removedVideoId = ref<number| undefined>(undefined);


    function initialize(asset: MediaAsset | null): ImageData | undefined {
        if (!asset) return undefined

        const data: ImageData = {
            key: `existing-${asset.id}`,
            assetId: asset.id,
            name: asset.name,
            url: asset.url,
            type: AssetType.EXISTING,
            size: asset.size,
            sort_order: asset.sort_order,
        }

        initialData.value = { ...data }

        return data
    }

    function addFile(file: File) {
        // Release previous local preview
        if (video.value?.type === AssetType.NEW) {
            URL.revokeObjectURL(video.value.url)
        }

        video.value = {
            key: `new-${generateClientId()}`,
            assetId: null,
            name: file.name,
            url: URL.createObjectURL(file),
            file,
            type: AssetType.NEW,
            size: file.size,
            sort_order: 0,
        }
    }

    function removeFile() {
        if (!video.value) return

        if (video.value.type === AssetType.NEW) {
            URL.revokeObjectURL(video.value.url)
        }else if (video.value.type === 'existing' && video.value.assetId){
            removedVideoId.value = video.value.assetId
        }

        video.value = undefined
    }

    function reset() {
        removeFile()

        video.value = initialData.value
            ? { ...initialData.value }
            : undefined
    }

    function cleanup() {
        if (video.value?.type === AssetType.NEW) {
            URL.revokeObjectURL(video.value.url)
        }
    }


    const isDirty = computed(() => {
        return JSON.stringify(video.value) !== JSON.stringify(initialData.value)
    })

    return {
        video,
        removedVideoId,
        isDirtyVideo: isDirty,
        addFile,
        removeFile,
        reset,
        cleanup,
    }
}
