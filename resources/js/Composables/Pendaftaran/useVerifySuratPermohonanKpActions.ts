import { ref, reactive, watch } from 'vue'
import { router, useForm } from '@inertiajs/vue3'
import { debounce } from 'lodash'
import type { KpActivity } from '@/types'

export function useVerifySuratPermohonanKpActions(initialFilters: any = {}) {
    // State
    const selectedId = ref<number | null>(null)
    const selectedItem = ref<any>(null)
    const verificationStatus = ref<string>('')
    const verificationNote = ref<string>('')
    const selectedKpCaseId = ref<number | null>(null)

    // Reactive states for Modals
    const isVerifyModalOpen = ref(false)
    const isGeneratePermohonanModalOpen = ref(false)
    const isGeneratePengantarModalOpen = ref(false)

    // Forms
    const form = useForm({
        status: '',
        catatan_penolakan: '',
    })

    const generateForm = useForm({
        nomor_surat: '',
    })

    const generatePengantarForm = useForm({
        nomor_surat_pengantar: '',
    })

    const filterParams = reactive({
        status: initialFilters?.status || '',
        search: initialFilters?.search || '',
        tahun_akademik: initialFilters?.tahun_akademik || '',
        semester: initialFilters?.semester || '',
    })

    // --- Verification Logic ---
    const openVerificationModal = (item: any, status: string) => {
        form.clearErrors()
        form.reset()
        selectedItem.value = item
        selectedId.value = item.id
        verificationStatus.value = status
        verificationNote.value = ''
        isVerifyModalOpen.value = true
    }

    const submitVerification = () => {
        if (!selectedId.value) return

        form.status = verificationStatus.value
        form.catatan_penolakan = verificationNote.value

        form.post(
            route('kp.verifikasi.surat.permohonan.verify', selectedId.value),
            {
                onSuccess: () => {
                    isVerifyModalOpen.value = false
                    form.reset()
                    selectedId.value = null
                    verificationNote.value = ''
                },
            },
        )
    }

    // --- Generate Surat Permohonan Logic ---
    const openGeneratePermohonanModal = (item: any) => {
        selectedItem.value = item
        selectedId.value = item.id
        generateForm.nomor_surat = item.nomor_surat || ''
        generateForm.clearErrors()
        isGeneratePermohonanModalOpen.value = true
    }

    const submitGenerate = () => {
        if (!selectedId.value) return

        generateForm.post(
            route('pdf.generate.surat-permohonan-kp', selectedId.value),
            {
                preserveScroll: true,
                onSuccess: () => {
                    isGeneratePermohonanModalOpen.value = false
                },
            },
        )
    }

    // --- Generate Surat Pengantar Logic ---
    const openGeneratePengantarModal = (item: any) => {
        selectedItem.value = item
        selectedId.value = item.id
        generatePengantarForm.nomor_surat_pengantar =
            item.nomor_surat_pengantar || ''
        generatePengantarForm.clearErrors()
        isGeneratePengantarModalOpen.value = true
    }

    const submitGeneratePengantar = () => {
        if (!selectedId.value) return

        generatePengantarForm.post(
            route('pdf.generate.surat-pengantar-kp', selectedId.value),
            {
                preserveScroll: true,
                onSuccess: () => {
                    isGeneratePengantarModalOpen.value = false
                },
            },
        )
    }

    // --- Filter Logic ---
    const handleFilter = debounce(() => {
        router.get(
            route('kp.verifikasi.surat.permohonan.index'),
            { ...filterParams, page: 1 },
            { preserveState: true, replace: true },
        )
    }, 500)

    const resetFilters = () => {
        filterParams.search = ''
        filterParams.status = ''
        filterParams.tahun_akademik = ''
        filterParams.semester = ''
    }

    const handlePeriodeSelect = (item: any) => {
        if (item.value === 'all') {
            filterParams.tahun_akademik = ''
            filterParams.semester = ''
        } else {
            const [tahun, semester] = item.value.split('|')
            filterParams.tahun_akademik = tahun
            filterParams.semester = semester
        }
    }

    const handleStatusSelect = (item: any) => {
        filterParams.status = item.value
    }

    const handlePageChange = (page: number) => {
        router.get(
            route('kp.verifikasi.surat.permohonan.index'),
            { ...filterParams, page },
            { preserveState: true, replace: true },
        )
    }

    // --- Activities Logic ---
    const loadActivities = (kpCaseId: number | null) => {
        const params: any = { ...filterParams }
        if (kpCaseId !== null) {
            params.kp_case_id = kpCaseId
        }

        router.get(route('kp.verifikasi.surat.permohonan.index'), params, {
            preserveScroll: true,
            preserveState: true,
            only: ['kpActivity', 'selectedKpCaseId', 'suratPermohonanList'],
        })
    }

    const isPeriodeActive = (periode: any) => {
        return periode?.status_periode === 'aktif'
    }

    // Watch for internal filter changes
    watch(filterParams, () => {
        handleFilter()
    })

    return {
        form,
        generateForm,
        generatePengantarForm,
        selectedItem,
        verificationStatus,
        verificationNote,
        isVerifyModalOpen,
        isGeneratePermohonanModalOpen,
        isGeneratePengantarModalOpen,
        filterParams,
        openVerificationModal,
        submitVerification,
        openGeneratePermohonanModal,
        submitGenerate,
        openGeneratePengantarModal,
        submitGeneratePengantar,
        handleStatusSelect,
        handlePeriodeSelect,
        handlePageChange,
        loadActivities,
        resetFilters,
        isPeriodeActive,
    }
}
