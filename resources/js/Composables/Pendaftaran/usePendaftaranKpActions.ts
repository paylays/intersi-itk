import { useForm } from '@inertiajs/vue3'
import { computed } from 'vue'
import type {
    PendaftaranKp,
    KpCase,
    JadwalInfo,
    Mahasiswa,
    KpActivity,
} from '@/types'

export interface PendaftaranPageProps {
    jadwalInfo: JadwalInfo
    kpCase?: KpCase | null
    pendaftaran?: PendaftaranKp | null
    mahasiswa: Mahasiswa
    canRegister: boolean
    canEdit: boolean
    hasLulusKp?: boolean
    kpActivities: KpActivity[]
}

export function usePendaftaranKpActions(props: PendaftaranPageProps) {
    const form = useForm({
        sks_lulus: props.pendaftaran?.sks_lulus || '',
        nama_mitra: props.pendaftaran?.nama_mitra || '',
        alamat_mitra: props.pendaftaran?.alamat_mitra || '',
        jenis_bidang: props.pendaftaran?.jenis_bidang || '',
    })

    const statusPendaftaran = computed(
        () => props.pendaftaran?.status?.toUpperCase() || null,
    )
    const statusKpGlobal = computed(() => props.kpCase?.status_kp || 'BELUM_KP')
    const isAlreadyGraduated = computed(
        () => props.hasLulusKp || statusKpGlobal.value === 'LULUS_KP',
    )
    const catatanPenolakan = computed(
        () => props.pendaftaran?.catatan_penolakan || null,
    )

    const isFormDisabled = computed(() => {
        if (form.processing) return true
        if (isAlreadyGraduated.value) return true
        if (
            statusPendaftaran.value === 'MENUNGGU_VERIFIKASI' ||
            statusPendaftaran.value === 'LOLOS_VERIFIKASI'
        )
            return true
        if (
            !props.jadwalInfo?.status &&
            statusPendaftaran.value !== 'GAGAL_VERIFIKASI'
        )
            return true
        return false
    })

    const isSubmitDisabled = computed(() => {
        if (form.processing) return true
        if (isAlreadyGraduated.value) return true
        if (statusPendaftaran.value === 'LOLOS_VERIFIKASI') return true
        if (statusPendaftaran.value === 'MENUNGGU_VERIFIKASI') return true
        if (
            !props.jadwalInfo?.status &&
            statusPendaftaran.value !== 'GAGAL_VERIFIKASI'
        )
            return true
        return false
    })

    const submitButtonText = computed(() => {
        if (form.processing) return 'Menyimpan...'
        switch (statusPendaftaran.value) {
            case 'GAGAL_VERIFIKASI':
                return 'Perbaiki & Kirim Ulang'
            case 'MENUNGGU_VERIFIKASI':
                return 'Menunggu Verifikasi'
            case 'LOLOS_VERIFIKASI':
                return 'Diterima (Lolos)'
            default:
                return 'Kirim Pendaftaran'
        }
    })

    const submitPendaftaran = () => {
        if (props.pendaftaran?.id) {
            form.put(route('kp.pendaftaran.update', props.pendaftaran.id), {
                preserveScroll: true,
            })
        } else {
            form.post(route('kp.pendaftaran.store'), {
                preserveScroll: true,
            })
        }
    }

    return {
        form,
        statusPendaftaran,
        statusKpGlobal,
        catatanPenolakan,
        isFormDisabled,
        isSubmitDisabled,
        submitButtonText,
        submitPendaftaran,
    }
}
