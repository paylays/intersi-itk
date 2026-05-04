import { router, useForm } from '@inertiajs/vue3'
import { computed } from 'vue'
import type {
    KpCase,
    Mahasiswa,
    SuratPermohonanKp,
    DefaultMitraKp,
} from '@/types'

export interface SuratPermohonanPageProps {
    kpCase?: KpCase | null
    mahasiswa: Mahasiswa
    canSubmitNew: boolean
    activeSurat?: SuratPermohonanKp | null
    suratHistory?: SuratPermohonanKp[]
    defaultMitra: DefaultMitraKp
    isLembarAvailable: boolean
    proposal?: any
    proposalStatus: { dosen: string | null; koorpro: string | null }
    isProposalApproved: boolean
}

export function useSuratPermohonanKpActions(props: SuratPermohonanPageProps) {
    // --- 1. Surat Aktif ---
    const lastSurat = computed(() => props.activeSurat ?? null)

    // --- 2. Resolve nama & alamat mitra ---
    const resolvedNamaMitra = computed(
        () =>
            lastSurat.value?.pengajuanMitraKp?.nama_mitra ||
            props.defaultMitra?.nama_mitra ||
            '',
    )
    const resolvedAlamatMitra = computed(
        () =>
            lastSurat.value?.pengajuanMitraKp?.alamat_mitra ||
            props.defaultMitra?.alamat_mitra ||
            '',
    )

    // --- 3. Form Definition ---
    const form = useForm({
        nama_mitra: resolvedNamaMitra.value,
        alamat_mitra: resolvedAlamatMitra.value,
        transkrip_nilai: null as File | null,
        proposal_kp: null as File | null,
        screenshot_persetujuan_mitra: null as File | null,
    })

    const requestSuratPengantarKpForm = useForm({})

    // --- 4. Computed Status ---
    const status_surat = computed(() => lastSurat.value?.status ?? null)
    const isResubmit = computed(() => status_surat.value === 'DITOLAK')
    const catatanPenolakan = computed(
        () => lastSurat.value?.catatan_penolakan ?? null,
    )

    const isPengantarRequested = computed(
        () => lastSurat.value?.is_pengantar_requested ?? false,
    )

    // --- 5. UI Helpers ---
    const statusLabel = computed(() => {
        if (!status_surat.value) return '-'
        if (status_surat.value === 'MENUNGGU_VERIFIKASI')
            return 'MENUNGGU VERIFIKASI'
        if (status_surat.value === 'DITERIMA') return 'DITERIMA'
        if (status_surat.value === 'DITOLAK') return 'DITOLAK'
        return status_surat.value
    })

    const statusBadgeVariant = computed(() => {
        if (!status_surat.value) return 'secondary'
        if (status_surat.value === 'MENUNGGU_VERIFIKASI') return 'warning'
        if (status_surat.value === 'DITERIMA') return 'success'
        if (status_surat.value === 'DITOLAK') return 'danger'
        return 'secondary'
    })

    const statusAlertInfo = computed(() => {
        if (status_surat.value === 'DITOLAK') {
            return {
                variant: 'danger',
                icon: 'fa fa-times-circle',
                title: 'Ditolak!',
                message:
                    catatanPenolakan.value ||
                    'Mohon perbaiki data Anda dan ajukan ulang.',
            }
        }
        if (status_surat.value === 'MENUNGGU_VERIFIKASI') {
            return {
                variant: 'warning',
                icon: 'fa fa-hourglass-half',
                title: 'Sedang Diproses!',
                message:
                    'Pengajuan Surat Permohonan KP Anda sedang diverifikasi oleh Tenaga Kependidikan FSTI.',
            }
        }
        if (status_surat.value === 'DITERIMA') {
            return {
                variant: 'success',
                icon: 'fa fa-check-circle',
                title: 'Diterima!',
                message:
                    'Pengajuan Surat Permohonan KP Anda telah diterima. Silahkan melakukan pengambilan dokumen di Ruang FSTI B110 (dalam 2-3 hari kerja).',
            }
        }
        if (!props.canSubmitNew && !status_surat.value) {
            return {
                variant: 'warning',
                icon: 'fa fa-exclamation-triangle',
                title: 'Belum Dapat Mengajukan!',
                message:
                    'Pastikan proposal KP Anda sudah disetujui sepenuhnya (Dosen & Koorpro) sebelum mengajukan surat permohonan kp.',
            }
        }
        return null
    })

    // --- 6. Form State ---
    const isFormDisabled = computed(() => {
        if (form.processing) return true
        if (status_surat.value === 'MENUNGGU_VERIFIKASI') return true
        if (status_surat.value === 'DITERIMA') return true
        if (!props.canSubmitNew && status_surat.value !== 'DITOLAK') return true
        return false
    })

    const isSubmitDisabled = computed(() => isFormDisabled.value)

    const submitButtonText = computed(() => {
        if (form.processing) return 'Menyimpan...'
        switch (status_surat.value) {
            case 'DITOLAK':
                return 'Perbaiki & Kirim Ulang'
            case 'MENUNGGU_VERIFIKASI':
                return 'Menunggu Verifikasi'
            case 'DITERIMA':
                return 'Telah Diterima'
            default:
                return 'Ajukan Surat Permohonan'
        }
    })

    // --- 7. Actions ---
    const submitSurat = () => {
        if (isResubmit.value && lastSurat.value?.id) {
            form.transform((data: any) => ({ ...data, _method: 'PUT' })).post(
                route('kp.surat.permohonan.update', {
                    suratPermohonanKp: lastSurat.value!.id,
                }),
                { onSuccess: () => {}, preserveScroll: true },
            )
        } else {
            form.post(route('kp.surat.permohonan.store'), {
                onSuccess: () => {},
                preserveScroll: true,
            })
        }
    }

    const requestSuratPengantarKp = () => {
        if (!lastSurat.value) return
        requestSuratPengantarKpForm.post(
            route('kp.surat.permohonan.request', lastSurat.value.id),
            {
                preserveScroll: true,
            },
        )
    }

    return {
        form,
        requestSuratPengantarKpForm,
        lastSurat,
        status_surat,
        isResubmit,
        catatanPenolakan,
        isPengantarRequested,
        resolvedNamaMitra,
        resolvedAlamatMitra,
        statusLabel,
        statusBadgeVariant,
        statusAlertInfo,
        isFormDisabled,
        isSubmitDisabled,
        submitButtonText,
        submitSurat,
        requestSuratPengantarKp,
    }
}
