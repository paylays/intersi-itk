import { computed, type Ref } from 'vue'
import defaultUserImage from '@/assets/images/default-user.png'

/**
 * Composable untuk resolve foto profil user dari berbagai sumber.
 * Menghilangkan duplikasi logika photo URL di PendaftaranKp, Bimbingan, dsb.
 */
export function usePhotoUrl(
    photo: Ref<string | null | undefined> | string | null | undefined,
) {
    const photoUrl = computed(() => {
        const raw =
            typeof photo === 'string' || photo === null || photo === undefined
                ? photo
                : photo.value

        if (!raw) return defaultUserImage
        return raw.startsWith('http') ? raw : `/storage/${raw}`
    })

    return { photoUrl, defaultUserImage }
}
