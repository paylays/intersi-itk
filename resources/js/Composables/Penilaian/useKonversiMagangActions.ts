import { computed, ref, watch } from 'vue'
import { router, useForm } from '@inertiajs/vue3'
import { debounce } from 'lodash'

// ---------------------------------------------------------------------------
// Types
// ---------------------------------------------------------------------------

export type PeriodeItem = {
    id: number
    tahun_akademik: string
    semester: string
    nama_periode?: string
}

export type KonversiItem = {
    id: number
    mahasiswa?: {
        nama?: string
        nim?: string
    }
    periode?: {
        tahun_akademik?: string
        semester?: string
        nama_periode?: string
    }
    status_kp?: string
    konversi_magang_at?: string | null
    konversi_magang_note?: string | null
}

export type StatusKp = 'LULUS_KP' | 'TIDAK_LULUS_KP'

// ---------------------------------------------------------------------------
// Helpers
// ---------------------------------------------------------------------------

export const statusLabel = (status?: string): string => {
    if (status === 'LULUS_KP') return 'Lulus KP'
    if (status === 'TIDAK_LULUS_KP') return 'Tidak Lulus KP'
    return status || '-'
}

export const statusColor = (status?: string): 'success' | 'error' => {
    return status === 'LULUS_KP' ? 'success' : 'error'
}

export const formatDate = (value?: string | null): string => {
    if (!value) return '-'
    try {
        return new Date(value).toLocaleString('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        })
    } catch {
        return value
    }
}

export const periodeLabel = (periode?: KonversiItem['periode']): string => {
    if (!periode) return '-'
    return (
        periode.nama_periode ||
        `${periode.tahun_akademik || '-'} (${periode.semester || '-'})`
    )
}

// ---------------------------------------------------------------------------
// Composable
// ---------------------------------------------------------------------------

interface KonversiMagangProps {
    filters?: {
        search?: string
        periode_id?: string
    }
}

export function useKonversiMagangActions(props: KonversiMagangProps) {
    // --- Modal state ---
    const isFormModalOpen = ref(false)

    // --- Form ---
    const form = useForm({
        nim: '',
        periode_id: '',
        status_kp: 'LULUS_KP' as string,
        konversi_magang_note: '',
    })

    const openFormModal = () => {
        form.clearErrors()
        form.reset()
        form.status_kp = 'LULUS_KP'
        isFormModalOpen.value = true
    }

    const closeFormModal = () => {
        isFormModalOpen.value = false
    }

    const submitKonversi = () => {
        form.post(route('konversi-magang-kp.store'), {
            preserveScroll: true,
            onSuccess: () => {
                isFormModalOpen.value = false
                form.reset()
                form.status_kp = 'LULUS_KP'
            },
        })
    }

    // --- Filter state ---
    const filterParams = ref({
        search: props.filters?.search || '',
        periode_id: props.filters?.periode_id || '',
    })

    const hasActiveFilters = computed(
        () =>
            filterParams.value.search !== '' ||
            filterParams.value.periode_id !== '',
    )

    const handleFilter = debounce(() => {
        router.get(
            route('konversi-magang-kp.index'),
            { ...filterParams.value, page: 1 },
            { preserveState: true, replace: true },
        )
    }, 400)

    watch(filterParams, () => handleFilter(), { deep: true })

    const resetFilters = () => {
        filterParams.value.search = ''
        filterParams.value.periode_id = ''
    }

    const handlePageChange = (page: number) => {
        router.get(
            route('konversi-magang-kp.index'),
            { ...filterParams.value, page },
            { preserveState: true, replace: true },
        )
    }

    return {
        // form
        form,
        isFormModalOpen,
        openFormModal,
        closeFormModal,
        submitKonversi,
        // filter
        filterParams,
        hasActiveFilters,
        resetFilters,
        handlePageChange,
    }
}
