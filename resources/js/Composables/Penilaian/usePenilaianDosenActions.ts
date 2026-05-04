import { computed, reactive, ref } from 'vue'
import { router, useForm } from '@inertiajs/vue3'
import { debounce } from 'lodash'

export interface PenilaianDosen {
    id: number
    nilai_laporan_kp: number
    nilai_poster: number
    nilai_presentasi: number
    nilai_akhir_dosen: number
    is_complete: boolean
}

export interface SeminarItem {
    id: number
    kp_case_id: number
    mahasiswa: {
        id: number
        nama: string
        nim: string
        user?: {
            id: number
            email: string
            photo?: string | null
        }
    }
    periode: {
        id: number
        semester: string
        tahun_akademik: string
        status_periode?: string
    }
    nama_mitra: string
    alamat_mitra: string
    status_kp: string | null
    is_finalized: boolean
    can_input_nilai: boolean
    pendaftaran_semhas_kp: null | {
        id: number
        judul_kp: string
        status: string
        file_laporan_kp_path?: string | null
        form_kp002_path?: string | null
        form_kp003_path?: string | null
        form_kp004_path?: string | null
        form_kp007_path?: string | null
        surat_publikasi_path?: string | null
        surat_orisinalitas_path?: string | null
        surat_selesai_kp_path?: string | null
        sertifikat_selesai_kp_path?: string | null
    }
    penilaian_dosen: PenilaianDosen | null
}

interface UsePenilaianDosenOptions {
    filters?: {
        search?: string
        periode_id?: string | number
    }
    defaultPeriodeId?: string | number
}

export function usePenilaianDosenActions(options: UsePenilaianDosenOptions = {}) {
    const filterParams = reactive({
        search: options.filters?.search || '',
        periode_id: options.filters?.periode_id || options.defaultPeriodeId || '',
    })

    const isModalOpen = ref(false)
    const selectedForPenilaian = ref<SeminarItem | null>(null)

    const form = useForm({
        nilai_laporan_kp: '' as string | number,
        nilai_poster: '' as string | number,
        nilai_presentasi: '' as string | number,
    })

    const handleFilter = debounce(() => {
        router.get(
            route('penilaian-dosen.index'),
            {
                ...filterParams,
            },
            {
                preserveState: true,
                replace: true,
                only: [
                    'mahasiswaSeminarHasil',
                    'filters',
                    'allPeriodes',
                    'selectedPeriodeId',
                    'selectedKpCaseId',
                ],
            },
        )
    }, 500)

    const resetFilters = () => {
        filterParams.search = ''
        filterParams.periode_id = options.defaultPeriodeId || ''
    }

    const hasActiveFilters = computed(() => {
        return (
            filterParams.search !== '' ||
            filterParams.periode_id !== (options.defaultPeriodeId || '')
        )
    })

    const openPenilaianModal = (item: SeminarItem) => {
        if (!item.can_input_nilai || item.is_finalized) return

        selectedForPenilaian.value = item
        form.nilai_laporan_kp = item.penilaian_dosen?.nilai_laporan_kp ?? ''
        form.nilai_poster = item.penilaian_dosen?.nilai_poster ?? ''
        form.nilai_presentasi = item.penilaian_dosen?.nilai_presentasi ?? ''
        form.clearErrors()
        isModalOpen.value = true
    }

    const closePenilaianModal = () => {
        isModalOpen.value = false
        selectedForPenilaian.value = null
        form.reset()
    }

    const submitPenilaian = () => {
        if (!selectedForPenilaian.value?.kp_case_id) return

        form.post(
            route('penilaian-dosen.store', selectedForPenilaian.value.kp_case_id),
            {
                preserveScroll: true,
                onSuccess: () => {
                    closePenilaianModal()
                },
            },
        )
    }

    const loadSeminarDetail = (kpCaseId: number | null) => {
        router.get(
            route('penilaian-dosen.index'),
            {
                ...filterParams,
                kp_case_id: kpCaseId,
            },
            {
                preserveScroll: true,
                preserveState: true,
                only: [
                    'mahasiswaSeminarHasil',
                    'filters',
                    'allPeriodes',
                    'selectedPeriodeId',
                    'selectedKpCaseId',
                ],
            },
        )
    }

    return {
        filterParams,
        isModalOpen,
        selectedForPenilaian,
        form,
        handleFilter,
        resetFilters,
        hasActiveFilters,
        openPenilaianModal,
        closePenilaianModal,
        submitPenilaian,
        loadSeminarDetail,
    }
}
