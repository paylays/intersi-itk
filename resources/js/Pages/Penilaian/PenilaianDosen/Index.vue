<template>
    <Head title="Seminar Hasil KP" />

    <AuthenticatedLayout>
        <PageBreadcrumb pageTitle="Penilaian Seminar Hasil KP" />

        <div class="space-y-6">
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
                <!-- LEFT COLUMN: LIST SEMINAR HASIL KP -->
                <div class="xl:col-span-2 space-y-6">
                    <ComponentCard title="Daftar Mahasiswa Bimbingan">
                        <template #action>
                            <Badge color="info" size="md">
                                <v-icon
                                    name="hi-solid-users"
                                    class="mr-1"
                                    scale="0.8"
                                />
                                {{
                                    mahasiswaSeminarHasil.total ||
                                    mahasiswaSeminarHasil.data.length
                                }}
                                Mahasiswa
                            </Badge>
                        </template>

                        <!-- === FILTERS === -->
                        <div
                            class="flex flex-col gap-4 mb-6 md:flex-row md:items-center md:justify-between"
                        >
                            <div
                                class="flex flex-wrap items-center flex-1 gap-4"
                            >
                                <!-- Search -->
                                <div class="relative w-full max-w-xs">
                                    <span
                                        class="absolute -translate-y-1/2 left-3 top-1/2 text-gray-400"
                                    >
                                        <v-icon
                                            name="hi-solid-search"
                                            scale="0.9"
                                        />
                                    </span>
                                    <input
                                        v-model="filterParams.search"
                                        type="text"
                                        placeholder="Cari Nama/NIM Mahasiswa..."
                                        class="w-full py-2.5 pl-10 pr-4 text-sm bg-white border border-gray-200 rounded-lg dark:bg-gray-800 dark:border-gray-700 focus:ring-2 focus:ring-brand-500/10 focus:border-brand-500 transition-all dark:text-white"
                                    />
                                </div>

                                <!-- Periode Filter -->
                                <div class="relative z-20">
                                    <DefaultDropdown
                                        :label="selectedPeriodeLabel"
                                        :items="periodeOptions"
                                        @select="handlePeriodeSelect"
                                    />
                                </div>

                                <!-- Reset -->
                                <button
                                    v-if="hasActiveFilters"
                                    @click="resetFilters"
                                    class="inline-flex items-center gap-1.5 text-sm font-medium text-error-500 hover:text-error-600 transition-colors ml-2"
                                    title="Bersihkan semua filter"
                                >
                                    <v-icon name="hi-refresh" scale="0.9" />
                                    Reset
                                </button>
                            </div>
                        </div>

                        <!-- === TABLE === -->
                        <div class="overflow-hidden">
                            <div
                                class="max-w-full overflow-x-auto custom-scrollbar"
                            >
                                <table class="min-w-full">
                                    <thead>
                                        <tr
                                            class="border-b border-gray-100 dark:border-gray-700"
                                        >
                                            <th
                                                class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-left min-w-[30px]"
                                            >
                                                #
                                            </th>
                                            <th
                                                class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-left min-w-[120px]"
                                            >
                                                Periode
                                            </th>
                                            <th
                                                class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-left min-w-[200px]"
                                            >
                                                Nama / NIM
                                            </th>
                                            <th
                                                class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-left min-w-[150px]"
                                            >
                                                Mitra
                                            </th>
                                            <th
                                                class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center min-w-[120px]"
                                            >
                                                Status SemHas
                                            </th>
                                            <th
                                                class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center min-w-[120px]"
                                            >
                                                Penilaian
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody
                                        class="divide-y divide-gray-100 dark:divide-gray-800"
                                    >
                                        <tr
                                            v-for="(
                                                item, index
                                            ) in mahasiswaSeminarHasil.data"
                                            :key="item.id"
                                            class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors"
                                            :class="{
                                                'bg-brand-50/50 dark:bg-brand-500/5':
                                                    item.kp_case_id ===
                                                    selectedKpCaseId,
                                            }"
                                        >
                                            <td
                                                class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400"
                                            >
                                                {{
                                                    (mahasiswaSeminarHasil.from ||
                                                        1) + index
                                                }}
                                            </td>
                                            <td class="px-6 py-4 text-sm">
                                                <div class="flex items-center">
                                                    <v-icon
                                                        v-if="
                                                            isPeriodeActive(
                                                                item.periode,
                                                            )
                                                        "
                                                        name="hi-solid-cube"
                                                        class="text-success-500 mr-2 text-[10px]"
                                                        title="Periode Aktif"
                                                    />
                                                    <span
                                                        class="capitalize text-gray-800 dark:text-gray-200 font-medium"
                                                    >
                                                        {{
                                                            formatPeriodeLabel(
                                                                item.periode,
                                                            )
                                                        }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-sm">
                                                <div class="flex flex-col">
                                                    <button
                                                        @click="
                                                            loadSeminarDetail(
                                                                item.kp_case_id,
                                                            )
                                                        "
                                                        class="text-left font-bold text-gray-800 dark:text-white hover:text-brand-500 transition-colors"
                                                    >
                                                        {{
                                                            item.mahasiswa.nama
                                                        }}
                                                    </button>
                                                    <span
                                                        class="text-xs text-gray-500"
                                                        >{{
                                                            item.mahasiswa.nim
                                                        }}</span
                                                    >
                                                </div>
                                            </td>
                                            <td
                                                class="px-6 py-4 text-sm whitespace-nowrap"
                                            >
                                                <div
                                                    class="flex flex-col gap-1"
                                                >
                                                    <span
                                                        class="font-medium text-gray-800 dark:text-gray-200 max-w-[250px] truncate"
                                                        :title="
                                                            item
                                                                .pendaftaran_semhas_kp
                                                                ?.judul_kp ||
                                                            'Tidak ada judul'
                                                        "
                                                    >
                                                        {{
                                                            item
                                                                .pendaftaran_semhas_kp
                                                                ?.judul_kp ||
                                                            'Tidak ada judul'
                                                        }}
                                                    </span>
                                                    <span
                                                        class="text-xs text-gray-500 max-w-[200px] truncate"
                                                        :title="item.nama_mitra"
                                                    >
                                                        {{ item.nama_mitra }}
                                                    </span>
                                                    <span
                                                        class="text-[10px] text-gray-400 max-w-[200px] truncate"
                                                        :title="
                                                            item.alamat_mitra
                                                        "
                                                    >
                                                        {{ item.alamat_mitra }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-6 py-4 text-sm text-center"
                                            >
                                                <Badge
                                                    v-if="
                                                        item.pendaftaran_semhas_kp
                                                    "
                                                    color="success"
                                                    variant="light"
                                                    size="sm"
                                                >
                                                    Sudah Daftar
                                                </Badge>
                                                <Badge
                                                    v-else
                                                    color="light"
                                                    variant="light"
                                                    size="sm"
                                                >
                                                    Belum Daftar
                                                </Badge>
                                            </td>
                                            <td
                                                class="px-6 py-4 text-sm text-center"
                                            >
                                                <button
                                                    type="button"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-brand-500 text-white hover:bg-brand-600 transition-all text-xs font-bold disabled:opacity-50 disabled:cursor-not-allowed"
                                                    :disabled="
                                                        !item.can_input_nilai ||
                                                        item.is_finalized
                                                    "
                                                    @click="
                                                        openPenilaianModal(item)
                                                    "
                                                >
                                                    {{
                                                        item.penilaian_dosen
                                                            ? 'Ubah Nilai'
                                                            : 'Input Nilai'
                                                    }}
                                                </button>
                                                <div
                                                    class="text-[10px] text-gray-400 mt-1 uppercase tracking-wider"
                                                >
                                                    {{
                                                        getPenilaianState(item)
                                                    }}
                                                </div>
                                            </td>
                                        </tr>
                                        <tr
                                            v-if="
                                                mahasiswaSeminarHasil.data
                                                    .length === 0
                                            "
                                        >
                                            <td
                                                colspan="6"
                                                class="px-6 py-10 text-center text-gray-500 italic"
                                            >
                                                Belum ada mahasiswa seminar
                                                hasil di periode ini.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div
                            class="flex justify-end mt-6"
                            v-if="mahasiswaSeminarHasil.data.length > 0"
                        >
                            <PaginationWithText
                                :total-pages="
                                    mahasiswaSeminarHasil.last_page ?? 0
                                "
                                :initial-page="
                                    mahasiswaSeminarHasil.current_page ?? 1
                                "
                                @page-change="handlePageChange"
                            />
                        </div>
                    </ComponentCard>
                </div>
                <!-- RIGHT COLUMN: Verifikasi Laporan & Status Kelulusan -->
                <div class="xl:col-span-1 space-y-6">
                    <!-- Data Seminar Card -->
                    <ComponentCard title="Detail Seminar Hasil">
                        <template v-if="selectedSeminarItem">
                            <div
                                v-if="selectedSeminarItem.pendaftaran_semhas_kp"
                                class="space-y-4"
                            >
                                <div>
                                    <h6
                                        class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1.5"
                                    >
                                        Judul KP
                                    </h6>
                                    <p
                                        class="text-sm font-medium text-gray-800 dark:text-white leading-relaxed mb-4"
                                    >
                                        {{
                                            selectedSeminarItem
                                                .pendaftaran_semhas_kp.judul_kp
                                        }}
                                    </p>

                                    <div
                                        class="flex flex-col gap-1 px-3 py-2.5 rounded-xl bg-gray-50 dark:bg-white/[0.02] border border-gray-100 dark:border-gray-800/50"
                                    >
                                        <div
                                            class="flex items-center gap-2 text-xs text-gray-600 dark:text-gray-400 font-medium"
                                        >
                                            <v-icon
                                                name="hi-solid-office-building"
                                                scale="0.8"
                                                class="text-brand-500"
                                            />
                                            <span>{{
                                                selectedSeminarItem.nama_mitra
                                            }}</span>
                                        </div>
                                        <div
                                            class="flex items-start gap-2 text-[10px] text-gray-500 dark:text-gray-500"
                                        >
                                            <v-icon
                                                name="hi-solid-location-marker"
                                                scale="0.7"
                                                class="mt-0.5"
                                            />
                                            <span>{{
                                                selectedSeminarItem.alamat_mitra
                                            }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div
                                    class="border-t border-gray-100 dark:border-gray-800 pt-4"
                                >
                                    <h6
                                        class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3"
                                    >
                                        Berkas Pengajuan
                                    </h6>
                                    <div class="flex flex-col gap-2.5">
                                        <template
                                            v-for="file in semhasFiles"
                                            :key="file.key"
                                        >
                                            <a
                                                v-if="file.path"
                                                :href="
                                                    route(
                                                        'penilaian-dosen.view-file',
                                                        {
                                                            kpCase: selectedSeminarItem.kp_case_id,
                                                            type: file.key,
                                                        },
                                                    )
                                                "
                                                target="_blank"
                                                class="inline-flex items-center gap-2 text-error-500 hover:text-error-600 transition-all font-medium text-sm group"
                                            >
                                                <div
                                                    class="flex size-8 items-center justify-center rounded-lg bg-error-50 text-error-500 dark:bg-error-500/10 transition-colors group-hover:bg-error-500 group-hover:text-white"
                                                >
                                                    <v-icon
                                                        name="bi-file-earmark-pdf-fill"
                                                        scale="0.9"
                                                    />
                                                </div>
                                                <span class="hover:underline">{{
                                                    file.label
                                                }}</span>
                                            </a>
                                        </template>
                                    </div>
                                </div>
                            </div>
                            <div
                                v-else
                                class="rounded-xl border border-warning-100 bg-warning-50/50 p-4 dark:border-warning-500/20 dark:bg-warning-500/5"
                            >
                                <div class="flex gap-3">
                                    <v-icon
                                        name="hi-solid-information-circle"
                                        class="text-warning-500 shrink-0"
                                    />
                                    <p
                                        class="text-xs text-warning-800 dark:text-warning-300"
                                    >
                                        Mahasiswa ini belum mendaftar Seminar
                                        Hasil KP.
                                    </p>
                                </div>
                            </div>
                        </template>
                        <div v-else class="text-center py-8">
                            <v-icon
                                name="hi-solid-cursor-click"
                                class="text-gray-300 mb-3"
                                scale="2"
                            />
                            <p class="text-sm text-gray-400 italic">
                                Pilih mahasiswa pada tabel untuk melihat detail.
                            </p>
                        </div>
                    </ComponentCard>

                    <!-- Status Kelulusan Card -->
                    <ComponentCard title="Status Kelulusan KP">
                        <div
                            class="flex flex-col items-center justify-center py-6 text-center"
                        >
                            <div
                                class="mb-4 flex size-20 items-center justify-center rounded-full transition-all"
                                :class="kpGraduationSummary.bgClass"
                            >
                                <v-icon
                                    :name="kpGraduationSummary.icon"
                                    scale="3"
                                    :class="kpGraduationSummary.textClass"
                                />
                            </div>
                            <h4
                                class="text-xl font-bold mb-1"
                                :class="kpGraduationSummary.textClass"
                            >
                                {{ kpGraduationSummary.title }}
                            </h4>
                            <p class="text-xs text-gray-500">
                                Status kelulusan mahasiswa saat ini
                            </p>
                        </div>
                    </ComponentCard>
                </div>
            </div>
        </div>

        <!-- === MODAL PENILAIAN === -->
        <Modal
            v-if="isModalOpen"
            @close="closePenilaianModal"
            :fullScreenBackdrop="true"
        >
            <template #body>
                <div
                    class="relative w-full max-w-xl bg-white rounded-3xl dark:bg-gray-900 overflow-hidden shadow-2xl m-4"
                >
                    <!-- Progress Bar Top -->
                    <div class="h-2 bg-brand-500 w-full"></div>

                    <!-- Header -->
                    <div
                        class="px-8 py-6 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between bg-white dark:bg-gray-900"
                    >
                        <div>
                            <h3
                                class="text-xl font-bold text-gray-800 dark:text-white"
                            >
                                Input Penilaian Dosen
                            </h3>
                            <p
                                v-if="selectedForPenilaian"
                                class="text-xs text-brand-500 font-medium mt-0.5"
                            >
                                {{ selectedForPenilaian.mahasiswa.nama }} ({{
                                    selectedForPenilaian.mahasiswa.nim
                                }})
                            </p>
                        </div>
                        <button
                            @click="closePenilaianModal"
                            class="p-2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors"
                        >
                            <v-icon name="hi-solid-x" scale="1.2" />
                        </button>
                    </div>

                    <!-- Body -->
                    <div
                        class="p-8 max-h-[70vh] overflow-y-auto custom-scrollbar"
                    >
                        <PenilaianDosenForm :form="form" />
                    </div>

                    <!-- Footer -->
                    <div
                        class="px-8 py-6 border-t border-gray-100 dark:border-gray-800 flex justify-end gap-3 bg-gray-50/50 dark:bg-white/[0.02]"
                    >
                        <Button
                            variant="outline"
                            @click="closePenilaianModal"
                            :disabled="form.processing"
                        >
                            Batal
                        </Button>
                        <Button
                            @click="submitPenilaian"
                            :disabled="form.processing || !canSubmit"
                            class="min-w-[120px]"
                        >
                            <v-icon
                                v-if="form.processing"
                                name="hi-refresh"
                                animation="spin"
                                class="mr-1.5"
                            />
                            Simpan Nilai
                        </Button>
                    </div>
                </div>
            </template>
        </Modal>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { Head } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageBreadcrumb from '@/Components/Common/PageBreadcrumb.vue'
import ComponentCard from '@/Components/ComponentCard.vue'
import Badge from '@/Components/Common/Badge.vue'
import Button from '@/Components/Common/Button.vue'
import Modal from '@/Components/Common/Modal.vue'
import DefaultDropdown from '@/Components/Common/DefaultDropdown.vue'
import PaginationWithText from '@/Components/PaginationWithText.vue'
import PenilaianDosenForm from '@/Components/Domain/Penilaian/PenilaianDosenForm.vue'
import {
    usePenilaianDosenActions,
    type SeminarItem,
} from '@/Composables/Penilaian/usePenilaianDosenActions'

const props = defineProps<{
    mahasiswaSeminarHasil: {
        data: Array<SeminarItem>
        links: Array<any>
        from?: number
        to?: number
        total?: number
        current_page?: number
        last_page?: number
    }
    filters?: {
        search?: string
        periode_id?: string
    }
    allPeriodes?: Array<{
        id: number
        label: string
        is_active: boolean
    }>
    selectedPeriodeId?: number
    selectedKpCaseId?: number | null
}>()

const defaultPeriodeIdValue = computed(() => {
    const active = props.allPeriodes?.find(p => p.is_active)
    return active ? active.id : ''
})

const {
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
} = usePenilaianDosenActions({
    filters: props.filters,
    defaultPeriodeId: defaultPeriodeIdValue.value,
})

// Watch filters
import { watch } from 'vue'
watch(
    () => filterParams.search,
    () => handleFilter(),
)
watch(
    () => filterParams.periode_id,
    () => handleFilter(),
)

const handlePageChange = (page: number) => {
    router.get(
        route('penilaian-dosen.index'),
        {
            ...filterParams,
            page,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    )
}

const handlePeriodeSelect = (item: any) => {
    filterParams.periode_id = item.value
}

const periodeOptions = computed(() => {
    return (
        props.allPeriodes?.map(p => ({
            label: p.label,
            value: p.id,
        })) || []
    )
})

const selectedPeriodeLabel = computed(() => {
    const found = props.allPeriodes?.find(p => p.id == filterParams.periode_id)
    return found ? found.label : 'Pilih Periode'
})

const selectedSeminarItem = computed(() => {
    return (
        props.mahasiswaSeminarHasil.data.find(
            item => item.kp_case_id === props.selectedKpCaseId,
        ) || null
    )
})

const formatPeriodeLabel = (
    periode: SeminarItem['periode'] | null | undefined,
): string => {
    if (!periode) return '-'
    return `${periode.tahun_akademik} ${periode.semester}`
}

const isPeriodeActive = (
    periode: SeminarItem['periode'] | null | undefined,
): boolean => {
    return periode?.status_periode === 'aktif'
}

const getPenilaianState = (item: SeminarItem) => {
    if (item.is_finalized) return 'Final'
    if (item.penilaian_dosen?.id) return 'Sudah Dinilai'
    if (!item.can_input_nilai) return 'Belum Bisa Dinilai'
    return 'Belum Dinilai'
}

const kpGraduationSummary = computed(() => {
    const status = selectedSeminarItem.value?.status_kp

    if (status === 'LULUS_KP') {
        return {
            icon: 'hi-solid-check-circle',
            title: 'Lulus',
            textClass: 'text-success-500',
            bgClass: 'bg-success-50 dark:bg-success-500/10',
        }
    }

    if (status === 'TIDAK_LULUS_KP') {
        return {
            icon: 'hi-solid-x-circle',
            title: 'Tidak Lulus',
            textClass: 'text-error-500',
            bgClass: 'bg-error-50 dark:bg-error-500/10',
        }
    }
    return {
        icon: 'la-hourglass-solid',
        title: 'Belum Ditentukan',
        textClass: 'text-gray-400',
        bgClass: 'bg-gray-50 dark:bg-white/5',
    }
})

const semhasFiles = computed(() => {
    const semhas = selectedSeminarItem.value?.pendaftaran_semhas_kp

    return [
        {
            key: 'laporan',
            label: 'Laporan KP',
            path: semhas?.file_laporan_kp_path,
        },
        {
            key: 'form_kp002',
            label: 'Form KP-002',
            path: semhas?.form_kp002_path,
        },
        {
            key: 'form_kp003',
            label: 'Form KP-003',
            path: semhas?.form_kp003_path,
        },
        {
            key: 'form_kp004',
            label: 'Form KP-004',
            path: semhas?.form_kp004_path,
        },
        {
            key: 'form_kp007',
            label: 'Form KP-007',
            path: semhas?.form_kp007_path,
        },
        {
            key: 'surat_publikasi',
            label: 'Surat Publikasi',
            path: semhas?.surat_publikasi_path,
        },
        {
            key: 'surat_orisinalitas',
            label: 'Surat Orisinalitas',
            path: semhas?.surat_orisinalitas_path,
        },
        {
            key: 'surat_selesai',
            label: 'Surat Selesai KP',
            path: semhas?.surat_selesai_kp_path,
        },
        {
            key: 'sertifikat_selesai',
            label: 'Sertifikat Selesai KP',
            path: semhas?.sertifikat_selesai_kp_path,
        },
    ]
})

const canSubmit = computed(() => {
    return (
        form.nilai_laporan_kp !== '' &&
        form.nilai_poster !== '' &&
        form.nilai_presentasi !== ''
    )
})

import { router } from '@inertiajs/vue3'
</script>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #e2e8f0;
    border-radius: 10px;
}
.dark .custom-scrollbar::-webkit-scrollbar-thumb {
    background: #334155;
}
</style>
