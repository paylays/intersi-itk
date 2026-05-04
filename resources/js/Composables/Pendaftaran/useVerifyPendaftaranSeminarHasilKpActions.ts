import { ref, reactive, watch, computed } from 'vue'
import { router, useForm } from '@inertiajs/vue3'
import { debounce } from 'lodash'

export function useVerifyPendaftaranSeminarHasilKpActions(
    initialFilters: any = {},
) {
    // State
    const selectedId = ref<number | null>(null)
    const selectedItem = ref<any>(null)
    const verificationStatus = ref<string>('')
    const verificationNote = ref<string>('')
    const selectedKpCaseId = ref<number | null>(null)

    // Reactive states for Modals
    const isVerifyModalOpen = ref(false)
    const isDeleteModalOpen = ref(false)

    // Forms
    const form = useForm({
        status: '',
        catatan_penolakan: '',
    })

    const filterParams = reactive({
        status: initialFilters?.status || '',
        search: initialFilters?.search || '',
        tahun_akademik: initialFilters?.tahun_akademik || '',
        semester: initialFilters?.semester || '',
    })

    const hasActiveFilters = computed(() => {
        return (
            filterParams.search ||
            filterParams.status ||
            filterParams.tahun_akademik ||
            filterParams.semester
        )
    })

    // --- Verification Logic ---
    const openVerificationModal = (item: any, status: string) => {
        form.clearErrors()
        form.reset()
        selectedItem.value = item
        selectedId.value = item.pendaftaran.id
        verificationStatus.value = status
        verificationNote.value = ''
        isVerifyModalOpen.value = true
    }

    const submitVerification = () => {
        if (!selectedId.value) return

        form.status = verificationStatus.value
        form.catatan_penolakan = verificationNote.value

        form.post(
            route(
                'kp.verifikasi.pendaftaran.seminar.hasil.verify',
                selectedId.value,
            ),
            {
                preserveScroll: true,
                onSuccess: () => {
                    isVerifyModalOpen.value = false
                    form.reset()
                    selectedId.value = null
                    verificationNote.value = ''
                },
            },
        )
    }

    // --- Delete Logic ---
    const openDeleteModal = (item: any) => {
        selectedItem.value = item
        isDeleteModalOpen.value = true
    }

    const confirmDelete = () => {
        if (!selectedItem.value) return

        router.delete(
            route(
                'kp.verifikasi.pendaftaran.seminar.hasil.destroy',
                selectedItem.value.pendaftaran.id,
            ),
            {
                preserveScroll: true,
                onSuccess: () => {
                    isDeleteModalOpen.value = false
                    selectedItem.value = null
                },
            },
        )
    }

    // --- Filter Logic ---
    const handleFilter = debounce(() => {
        router.get(
            route('kp.verifikasi.pendaftaran.seminar.hasil.index'),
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
            route('kp.verifikasi.pendaftaran.seminar.hasil.index'),
            { ...filterParams, page },
            { preserveState: true, replace: true },
        )
    }

    // --- View File Logic ---

    // --- Activities Logic ---
    const loadActivities = (kpCaseId: number | null) => {
        const params: any = { ...filterParams }
        if (kpCaseId !== null) {
            params.kp_case_id = kpCaseId
        }

        router.get(
            route('kp.verifikasi.pendaftaran.seminar.hasil.index'),
            params,
            {
                preserveScroll: true,
                preserveState: true,
                only: ['kpActivities', 'selectedKpCaseId', 'pendaftarans'],
            },
        )
    }

    const formatPeriodeLabel = (periode: any) => {
        if (!periode) return '-'
        return `${periode.tahun_akademik} ${periode.semester ? String(periode.semester).charAt(0).toUpperCase() + String(periode.semester).slice(1) : ''}`
    }

    const isPeriodeActive = (periode: any) => {
        return (
            periode?.status_periode === 'aktif' ||
            periode?.is_active === 1 ||
            periode?.is_active === true
        )
    }

    const handleExport = (format: 'pdf' | 'excel') => {
        const url = route('kp.verifikasi.pendaftaran.seminar.hasil.export', {
            format,
            ...filterParams,
        })
        window.open(url, '_blank')
    }

    // Watch for internal filter changes
    watch(filterParams, () => {
        handleFilter()
    })

    return {
        form,
        selectedItem,
        verificationStatus,
        verificationNote,
        isVerifyModalOpen,
        isDeleteModalOpen,
        filterParams,
        hasActiveFilters,
        openVerificationModal,
        submitVerification,
        openDeleteModal,
        confirmDelete,
        handleStatusSelect,
        handlePeriodeSelect,
        handlePageChange,
        loadActivities,
        resetFilters,
        isPeriodeActive,
        formatPeriodeLabel,
        handleExport,
    }
}
