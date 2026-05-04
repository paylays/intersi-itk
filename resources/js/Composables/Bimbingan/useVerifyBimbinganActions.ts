import { ref, reactive, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import type { Bimbingan, MahasiswaBimbinganItem } from '@/types'

export function useVerifyBimbinganActions(initialFilters?: any) {
    // --- State Management ---
    const isProcessing = ref(false)
    const isLoadingDetail = ref(false)
    const isDetailModalOpen = ref(false)
    const selectedStudent = ref<MahasiswaBimbinganItem | null>(null)
    const selectedBimbingan = ref<Bimbingan | null>(null)

    // --- Filters ---
    const filterParams = reactive({
        search: initialFilters?.search || '',
        tahun_akademik: initialFilters?.tahun_akademik || '',
        semester: initialFilters?.semester || '',
    })

    const hasActiveFilters = computed(
        () =>
            filterParams.search !== '' ||
            filterParams.tahun_akademik !== '' ||
            filterParams.semester !== '',
    )

    // --- Actions ---
    const applyFilters = () => {
        router.get(
            route('bimbingan.dosen.index'),
            {
                search: filterParams.search,
                tahun_akademik: filterParams.tahun_akademik,
                semester: filterParams.semester,
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                only: ['mahasiswaBimbingan', 'filters', 'summaryStats'],
            },
        )
    }

    const handlePageChange = (page: number) => {
        router.get(
            route('bimbingan.dosen.index'),
            {
                search: filterParams.search,
                tahun_akademik: filterParams.tahun_akademik,
                semester: filterParams.semester,
                page,
            },
            {
                preserveState: true,
                preserveScroll: true,
            },
        )
    }

    // --- Detail & Verification Logic ---
    const openDetailModal = (item: MahasiswaBimbinganItem) => {
        selectedStudent.value = item
        isDetailModalOpen.value = true

        // Load detail history via partial reload
        isLoadingDetail.value = true
        router.get(
            route('bimbingan.dosen.index'),
            {
                ...filterParams,
                kp_case_id: item.kp_case_id,
            },
            {
                preserveScroll: true,
                preserveState: true,
                only: ['bimbingans', 'selectedKpCaseId'],
                onFinish: () => {
                    isLoadingDetail.value = false
                },
            },
        )
    }

    const closeDetailModal = () => {
        isDetailModalOpen.value = false
        selectedStudent.value = null

        // Remove kp_case_id from URL
        router.get(
            route('bimbingan.dosen.index'),
            {
                ...filterParams,
            },
            {
                preserveScroll: true,
                preserveState: true,
                replace: true,
                only: ['bimbingans', 'selectedKpCaseId'],
            },
        )
    }

    const submitVerification = (bimbinganId: number) => {
        isProcessing.value = true

        router.post(
            route('bimbingan.dosen.approve', bimbinganId),
            {},
            {
                preserveScroll: true,
                onSuccess: () => {
                    // Update local data if needed or let Inertia handle it
                },
                onFinish: () => {
                    isProcessing.value = false
                },
            },
        )
    }

    return {
        // States
        isProcessing,
        isLoadingDetail,
        isDetailModalOpen,
        selectedStudent,
        selectedBimbingan,
        filterParams,
        hasActiveFilters,

        // Actions
        applyFilters,
        handlePageChange,
        openDetailModal,
        closeDetailModal,
        submitVerification,
    }
}
