import { computed, ref, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import { debounce } from 'lodash'

// ---------------------------------------------------------------------------
// Types
// ---------------------------------------------------------------------------

export type KpCaseRow = {
    id: number
    mahasiswa: {
        nama: string
        nim: string
        email?: string
        user?: { id: number; name: string; email: string; photo: string | null }
    }
    dosen: { id: number; nama_dosen: string; nip: string | null } | null
    mitra?: { nama: string; alamat: string | null }
    periode: { semester: string; tahun_akademik: string } | null
    judul_kp: string | null
    status_kp: string | null
    status_kp_label: string | null
    status_kp_color: string | null
    penilaian_dosen: {
        complete: boolean
        nilai_akhir: number | null
        nilai_laporan_kp?: number | null
        nilai_poster?: number | null
        nilai_presentasi?: number | null
    }
    penilaian_pembimbing_lapangan: {
        complete: boolean
        nilai_akhir: number | null
        nilai_laporan_kp?: number | null
        nilai_kinerja?: number | null
    }
    pendaftaran_seminar_hasil_kp?: {
        id: number | null
        form_kp003_path: string | null
    }
    nilai_akhir_kp: number | null
    is_finalized: boolean
    rekomendasi_status: string | null
    rekomendasi_status_label: string | null
    rekomendasi_status_color: string | null
    can_finalize: boolean
}

export type DosenGroup = {
    key: string
    dosenId: number | null
    nama: string
    nip: string | null
    rows: KpCaseRow[]
    totalMahasiswa: number
    siapFinalisasi: number
    nilaiDosenLengkap: number
    nilaiLapanganLengkap: number
}

// ---------------------------------------------------------------------------
// Helpers
// ---------------------------------------------------------------------------

const TEXT_TRUNCATE_MAX_LENGTH = 28

export const truncateText = (
    text: string | null | undefined,
    maxLength = TEXT_TRUNCATE_MAX_LENGTH,
) => {
    const normalized = (text || '').trim()
    if (!normalized) return '-'
    if (normalized.length <= maxLength) return normalized
    return `${normalized.slice(0, maxLength)}...`
}

export const formatScore = (value: number | null | undefined) => {
    if (value === null || value === undefined) return '-'
    return Number(value).toFixed(2)
}

export const formatStatusLabel = (label: string | null) => label || '-'

type BadgeColor =
    | 'primary'
    | 'success'
    | 'error'
    | 'warning'
    | 'info'
    | 'light'
    | 'dark'

export const statusColor = (color: string | null): BadgeColor => {
    const colorMap: Record<string, BadgeColor> = {
        success: 'success',
        primary: 'primary',
        secondary: 'light',
        danger: 'error',
        warning: 'warning',
        info: 'info',
        light: 'light',
        dark: 'dark',
    }
    return colorMap[color ?? ''] ?? 'light'
}

const dosenSignature = (
    nama: string | null | undefined,
    nip: string | null | undefined,
) => `${(nama || '').trim().toLowerCase()}::${(nip || '').trim().toLowerCase()}`

// ---------------------------------------------------------------------------
// Composable
// ---------------------------------------------------------------------------

interface MonitoringProps {
    kpCases: {
        data: KpCaseRow[]
        links: Array<any>
        from?: number
        current_page?: number
        last_page?: number
    }
    dosens: Array<{ id: number; nama_dosen: string; nip: string | null }>
    summaryStats: {
        total: number
        siap_finalisasi: number
        menunggu_dosen: number
        menunggu_pembimbing_lapangan: number
        lulus: number
        tidak_lulus: number
    }
    filters?: {
        search?: string
        kelengkapan?: string
        status_kp?: string
        periode_id?: number
    }
    periodes: Array<{
        id: number
        semester: string
        tahun_akademik: string
        is_active: boolean
    }>
    selectedPeriodeId: number
}

export function useMonitoringPenilaianActions(props: MonitoringProps) {
    // --- Modal state ---
    const isFinalizeModalOpen = ref(false)
    const pendingFinalizeId = ref<number | null>(null)

    const isReviewModalOpen = ref(false)
    const selectedReviewData = ref<KpCaseRow | null>(null)

    // --- Filter state ---
    const filterParams = ref({
        search: props.filters?.search || '',
        kelengkapan: props.filters?.kelengkapan || '',
        status_kp: props.filters?.status_kp || '',
        periode_id: props.selectedPeriodeId || null,
    })

    const hasActiveFilters = computed(
        () =>
            filterParams.value.search !== '' ||
            filterParams.value.kelengkapan !== '' ||
            filterParams.value.status_kp !== '',
    )

    const handleFilter = debounce(() => {
        router.get(
            route('kp.penilaian.index'),
            { ...filterParams.value, page: 1 },
            { preserveState: true, replace: true },
        )
    }, 400)

    watch(filterParams, () => handleFilter(), { deep: true })

    const resetFilters = () => {
        filterParams.value.search = ''
        filterParams.value.kelengkapan = ''
        filterParams.value.status_kp = ''
        filterParams.value.periode_id = props.selectedPeriodeId || null
    }

    const switchPeriode = (id: number) => {
        filterParams.value.periode_id = id
        // No need to call handleFilter manually because the watch on filterParams will trigger it
    }

    const handlePageChange = (page: number) => {
        router.get(
            route('kp.penilaian.index'),
            { ...filterParams.value, page },
            { preserveState: true, replace: true },
        )
    }

    // --- Grouping logic ---
    const dosenGroups = computed<DosenGroup[]>(() => {
        const groupsMap = new Map<string, DosenGroup>()
        const dosenKeyBySignature = new Map<string, string>()

        props.dosens.forEach(dosen => {
            const key = `dosen-${dosen.id}`
            dosenKeyBySignature.set(
                dosenSignature(dosen.nama_dosen, dosen.nip),
                key,
            )
            groupsMap.set(key, {
                key,
                dosenId: dosen.id,
                nama: dosen.nama_dosen,
                nip: dosen.nip || null,
                rows: [],
                totalMahasiswa: 0,
                siapFinalisasi: 0,
                nilaiDosenLengkap: 0,
                nilaiLapanganLengkap: 0,
            })
        })

        props.kpCases.data.forEach(row => {
            const namaDosen =
                row.dosen?.nama_dosen || 'Belum ada dosen pembimbing'
            const nipDosen = row.dosen?.nip || null
            const seededKey = row.dosen
                ? dosenKeyBySignature.get(dosenSignature(namaDosen, nipDosen))
                : null
            const key =
                row.dosen?.id != null
                    ? `dosen-${row.dosen.id}`
                    : seededKey ||
                      `unassigned::${namaDosen}::${nipDosen || '-'}`

            if (!groupsMap.has(key)) {
                groupsMap.set(key, {
                    key,
                    dosenId: row.dosen?.id ?? null,
                    nama: namaDosen,
                    nip: nipDosen,
                    rows: [],
                    totalMahasiswa: 0,
                    siapFinalisasi: 0,
                    nilaiDosenLengkap: 0,
                    nilaiLapanganLengkap: 0,
                })
            }

            const group = groupsMap.get(key)!
            group.rows.push(row)
            group.totalMahasiswa += 1
            if (row.can_finalize) group.siapFinalisasi += 1
            if (row.penilaian_dosen.complete) group.nilaiDosenLengkap += 1
            if (row.penilaian_pembimbing_lapangan.complete)
                group.nilaiLapanganLengkap += 1
        })

        return Array.from(groupsMap.values()).sort((a, b) => {
            if (a.dosenId === null && b.dosenId !== null) return 1
            if (a.dosenId !== null && b.dosenId === null) return -1
            return a.nama.localeCompare(b.nama)
        })
    })

    // --- Selected dosen ---
    const selectedDosenKey = ref('')

    watch(
        dosenGroups,
        groups => {
            if (!groups.length) {
                selectedDosenKey.value = ''
                return
            }
            const hasSelection = groups.some(
                g => g.key === selectedDosenKey.value,
            )
            if (!hasSelection) {
                selectedDosenKey.value = groups[0].key
            }
        },
        { immediate: true },
    )

    const selectedDosen = computed(() =>
        dosenGroups.value.find(g => g.key === selectedDosenKey.value),
    )

    const selectedMahasiswa = computed(() => selectedDosen.value?.rows || [])

    const selectDosen = (key: string) => {
        selectedDosenKey.value = key
    }

    // --- Finalize action ---
    const openFinalizeModal = (kpCaseId: number) => {
        pendingFinalizeId.value = kpCaseId
        isFinalizeModalOpen.value = true
    }

    const confirmFinalize = () => {
        if (!pendingFinalizeId.value) return
        router.post(
            route('kp.penilaian.finalize', { kpCase: pendingFinalizeId.value }),
            {},
            {
                preserveScroll: true,
                preserveState: true,
                onSuccess: () => {
                    isFinalizeModalOpen.value = false
                    pendingFinalizeId.value = null
                },
            },
        )
    }

    const isFormKp006Available = (row: KpCaseRow) => row.is_finalized

    // --- Review action ---
    const openReviewModal = (row: KpCaseRow) => {
        selectedReviewData.value = row
        isReviewModalOpen.value = true
    }

    const closeReviewModal = () => {
        isReviewModalOpen.value = false
        selectedReviewData.value = null
    }

    // --- Unfinalize action ---
    const isUnfinalizeModalOpen = ref(false)
    const pendingUnfinalizeId = ref<number | null>(null)

    const openUnfinalizeModal = (kpCaseId: number) => {
        pendingUnfinalizeId.value = kpCaseId
        isUnfinalizeModalOpen.value = true
    }

    const confirmUnfinalize = () => {
        if (!pendingUnfinalizeId.value) return
        router.post(
            route('kp.penilaian.unfinalize', {
                kpCase: pendingUnfinalizeId.value,
            }),
            {},
            {
                preserveScroll: true,
                preserveState: true,
                onSuccess: () => {
                    isUnfinalizeModalOpen.value = false
                    pendingUnfinalizeId.value = null
                },
            },
        )
    }

    return {
        // filter
        filterParams,
        hasActiveFilters,
        resetFilters,
        handlePageChange,
        switchPeriode,
        // grouping
        dosenGroups,
        selectedDosenKey,
        selectedDosen,
        selectedMahasiswa,
        selectDosen,
        // finalize modal
        isFinalizeModalOpen,
        pendingFinalizeId,
        openFinalizeModal,
        confirmFinalize,
        // review modal
        isReviewModalOpen,
        selectedReviewData,
        openReviewModal,
        closeReviewModal,
        // unfinalize modal
        isUnfinalizeModalOpen,
        openUnfinalizeModal,
        confirmUnfinalize,
        // helpers
        isFormKp006Available,
        truncateText,
        formatScore,
        formatStatusLabel,
        statusColor,
    }
}
