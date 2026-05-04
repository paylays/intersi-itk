import { ref, reactive, computed, watch } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import { debounce } from 'lodash'
import type { KpActivity } from '@/types'

export function useVerifyPendaftaranKpActions(initialFilters: any = {}) {
    const selectedId = ref<number | null>(null)
    const selectedItem = ref<any>(null)
    const verificationStatus = ref<string>('')
    const verificationNote = ref<string>('')
    const kpActivities = ref<KpActivity[] | null>(null)
    const selectedKpCaseId = ref<number | null>(null)

    // Reactive states for Modals
    const isVerifyModalOpen = ref(false)
    const isDeleteModalOpen = ref(false)

    const form = useForm({
        status: '',
        catatan_penolakan: '',
    })

    const filterParams = reactive({
        status: initialFilters?.status || '',
        tahun_akademik: initialFilters?.tahun_akademik || '',
        semester: initialFilters?.semester || '',
        search: initialFilters?.search || '',
    })

    // --- Verification Logic ---
    const openVerificationModal = (
        pendaftaranId: number,
        status: string,
        pendaftarans: any[],
    ) => {
        form.clearErrors()
        form.reset()
        selectedId.value = pendaftaranId
        verificationStatus.value = status
        selectedItem.value = pendaftarans.find(
            (item: any) => item.pendaftaran.id === pendaftaranId,
        )
        isVerifyModalOpen.value = true
    }

    const submitVerification = () => {
        if (!selectedId.value) return

        form.status = verificationStatus.value
        form.catatan_penolakan = verificationNote.value

        form.post(route('kp.verifikasi.pendaftaran.verify', selectedId.value), {
            onSuccess: () => {
                isVerifyModalOpen.value = false
                form.reset()
                selectedId.value = null
                verificationNote.value = ''
            },
        })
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
                'kp.verifikasi.pendaftaran.destroy',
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
            route('kp.verifikasi.pendaftaran.index'),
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

    const hasActiveFilters = computed(() => {
        return (
            filterParams.search !== '' ||
            filterParams.status !== '' ||
            filterParams.tahun_akademik !== '' ||
            filterParams.semester !== ''
        )
    })

    const handlePageChange = (page: number) => {
        router.get(
            route('kp.verifikasi.pendaftaran.index'),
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

        router.get(route('kp.verifikasi.pendaftaran.index'), params, {
            preserveScroll: true,
            preserveState: true,
            only: ['kpActivities', 'selectedKpCaseId', 'pendaftarans'],
        })
    }

    // --- Export Logic ---
    const handleExport = (format: 'pdf' | 'excel') => {
        const exportType =
            format === 'pdf' ? 'pendaftaran_kp_pdf' : 'pendaftaran_kp_excel'
        const params = new URLSearchParams({
            status: filterParams.status,
            tahun_akademik: filterParams.tahun_akademik,
            semester: filterParams.semester,
        })
        window.open(
            route('global.export', { type: exportType }) +
                '?' +
                params.toString(),
            '_blank',
        )
    }

    // --- Helpers ---
    const formatPeriodeLabel = (periode: any) => {
        if (!periode) return '-'
        return `${periode.tahun_akademik} ${periode.semester ? periode.semester : ''}`
    }

    const isPeriodeActive = (periode: any) => {
        return periode?.status_periode === 'aktif'
    }

    // Watch for internal filter changes
    watch(filterParams, () => {
        handleFilter()
    })

    // Watch for success to close modal (if used manually)
    watch(
        () => form.wasSuccessful,
        success => {
            if (success && isVerifyModalOpen.value) {
                isVerifyModalOpen.value = false
            }
        },
    )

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
        handleFilter,
        resetFilters,
        handlePeriodeSelect,
        handleStatusSelect,
        handlePageChange,
        loadActivities,
        handleExport,
        formatPeriodeLabel,
        isPeriodeActive,
    }
}

// Helper for useForm inside composable
import { useForm } from '@inertiajs/vue3'
