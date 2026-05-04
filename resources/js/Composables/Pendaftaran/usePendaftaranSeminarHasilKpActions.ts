import { useForm } from '@inertiajs/vue3'
import { computed } from 'vue'
import type {
    JadwalInfo,
    KpActivity,
    KpCase,
    Mahasiswa,
    PendaftaranSeminarHasilKp,
} from '@/types'

export interface PendaftaranSeminarHasilKpPageProps {
    jadwalInfo: JadwalInfo
    kpCase?: KpCase | null
    pendaftaran?: PendaftaranSeminarHasilKp | null
    mahasiswa: Mahasiswa
    canRegister: boolean
    canEdit: boolean
    hasLulusKp?: boolean
    kpActivities: KpActivity[]
    laporan?: any
    laporanStatus?: { dosen: string | null; koorpro: string | null }
    isLaporanApproved?: boolean
    isFormKp004Available?: boolean
    nilaiLaporanKp?: number | null
    nilaiKinerja?: number | null
}

export function usePendaftaranSeminarHasilKpActions(
    props: PendaftaranSeminarHasilKpPageProps,
) {
    const form = useForm({
        judul_kp: props.pendaftaran?.judul_kp || '',
        nilai_laporan_kp: props.nilaiLaporanKp ?? ('' as number | string),
        nilai_kinerja: props.nilaiKinerja ?? ('' as number | string),
        file_laporan_kp: null as File | null,
        form_kp002: null as File | null,
        form_kp003: null as File | null,
        form_kp004: null as File | null,
        form_kp007: null as File | null,
        surat_selesai_kp: null as File | null,
        sertifikat_selesai_kp: null as File | null,
        surat_publikasi: null as File | null,
        surat_orisinalitas: null as File | null,
    })

    const statusPendaftaran = computed(() => props.pendaftaran?.status || null)
    const isResubmit = computed(
        () => statusPendaftaran.value === 'GAGAL_VERIFIKASI',
    )
    const catatanPenolakan = computed(
        () => props.pendaftaran?.catatan_penolakan || null,
    )

    const isLaporanApproved = computed(() => props.isLaporanApproved ?? false)
    const isFormKp004Available = computed(
        () => props.isFormKp004Available ?? false,
    )

    const statusLabel = computed(() => {
        if (!statusPendaftaran.value) return '-'
        if (statusPendaftaran.value === 'MENUNGGU_VERIFIKASI')
            return 'MENUNGGU VERIFIKASI'
        if (statusPendaftaran.value === 'LOLOS_VERIFIKASI')
            return 'LOLOS VERIFIKASI'
        if (statusPendaftaran.value === 'GAGAL_VERIFIKASI')
            return 'GAGAL VERIFIKASI'
        return statusPendaftaran.value
    })

    const statusBadgeVariant = computed(() => {
        if (!statusPendaftaran.value) return 'secondary'
        if (statusPendaftaran.value === 'MENUNGGU_VERIFIKASI') return 'warning'
        if (statusPendaftaran.value === 'LOLOS_VERIFIKASI') return 'success'
        if (statusPendaftaran.value === 'GAGAL_VERIFIKASI') return 'danger'
        return 'secondary'
    })

    const statusAlertInfo = computed(() => {
        if (statusPendaftaran.value === 'GAGAL_VERIFIKASI') {
            return {
                variant: 'danger',
                icon: 'fa fa-times-circle',
                title: 'Gagal Verifikasi!',
                message:
                    catatanPenolakan.value ||
                    'Mohon perbaiki data Anda dan submit ulang.',
            }
        }

        if (statusPendaftaran.value === 'MENUNGGU_VERIFIKASI') {
            return {
                variant: 'warning',
                icon: 'fa fa-hourglass-half',
                title: 'Sedang Diproses!',
                message:
                    'Data Anda sedang diverifikasi oleh Tenaga Kependidikan FSTI.',
            }
        }

        if (statusPendaftaran.value === 'LOLOS_VERIFIKASI') {
            return {
                variant: 'success',
                icon: 'fa fa-check-circle',
                title: 'Selamat!',
                message:
                    'Pendaftaran Seminar Hasil KP Anda telah diterima (LOLOS VERIFIKASI).',
            }
        }

        return null
    })

    const isFormDisabled = computed(() => {
        const isRejected = statusPendaftaran.value === 'GAGAL_VERIFIKASI'

        if (form.processing) return true
        if (statusPendaftaran.value === 'MENUNGGU_VERIFIKASI') return true
        if (statusPendaftaran.value === 'LOLOS_VERIFIKASI') return true
        if (
            !props.jadwalInfo?.status &&
            statusPendaftaran.value !== 'GAGAL_VERIFIKASI'
        ) {
            return true
        }
        if (!isRejected && !isLaporanApproved.value) return true

        return false
    })

    const isSubmitDisabled = computed(() => {
        if (isFormDisabled.value) return true
        if (!props.pendaftaran && !isFormKp004Available.value) return true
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
        if (isResubmit.value && props.pendaftaran?.id) {
            form.transform((data: any) => ({ ...data, _method: 'PUT' })).post(
                route('pendaftaran-seminar-hasil-kp.update', {
                    pendaftaranSeminarHasilKp: props.pendaftaran.id,
                }),
                {
                    forceFormData: true,
                    onSuccess: () => {},
                    preserveScroll: true,
                },
            )

            return
        }

        form.post(route('pendaftaran-seminar-hasil-kp.store'), {
            forceFormData: true,
            onSuccess: () => {},
            preserveScroll: true,
        })
    }

    return {
        form,
        statusPendaftaran,
        statusLabel,
        statusBadgeVariant,
        statusAlertInfo,
        isFormDisabled,
        isSubmitDisabled,
        isFormKp004Available,
        submitButtonText,
        submitPendaftaran,
    }
}
