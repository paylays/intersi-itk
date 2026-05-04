<template>
    <Head title="Manajemen Mahasiswa Bimbingan" />

    <AuthenticatedLayout :title="'Manajemen Mahasiswa Bimbingan'">
        <PageBreadcrumb pageTitle="Data Bimbingan" />

        <div class="space-y-6">
            <!-- === SUMMARY STATS CARDS === -->
            <div
                class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-6"
            >
                <!-- Total Mahasiswa -->
                <div
                    class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Total Mahasiswa
                            </p>
                            <h4
                                class="mt-1 text-2xl font-bold text-gray-800 dark:text-white"
                            >
                                {{ summaryStats.total_mahasiswa }}
                            </h4>
                        </div>
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/10"
                        >
                            <v-icon name="hi-solid-users" size="24" />
                        </div>
                    </div>
                    <div class="mt-3 flex items-center gap-1 text-xs">
                        <span class="text-gray-400">{{
                            summaryStats.periode_label
                        }}</span>
                    </div>
                </div>

                <!-- Menunggu Persetujuan -->
                <div
                    class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Menunggu Review
                            </p>
                            <h4
                                class="mt-1 text-2xl font-bold text-gray-800 dark:text-white"
                            >
                                {{ summaryStats.menunggu }}
                            </h4>
                        </div>
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-warning-50 text-warning-500 dark:bg-warning-500/10"
                        >
                            <v-icon name="la-hourglass-solid" size="24" />
                        </div>
                    </div>
                    <div class="mt-3 flex items-center gap-1 text-xs">
                        <span class="text-warning-500 font-medium"
                            >Bimbingan Baru</span
                        >
                    </div>
                </div>

                <!-- Telah Disetujui -->
                <div
                    class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Sudah Disetujui
                            </p>
                            <h4
                                class="mt-1 text-2xl font-bold text-gray-800 dark:text-white"
                            >
                                {{ summaryStats.disetujui }}
                            </h4>
                        </div>
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-success-50 text-success-500 dark:bg-success-500/10"
                        >
                            <v-icon name="hi-solid-check-circle" size="24" />
                        </div>
                    </div>
                    <div class="mt-3 flex items-center gap-1 text-xs">
                        <span class="text-success-500 font-medium"
                            >Telah Diverifikasi</span
                        >
                    </div>
                </div>

                <!-- Total Catatan -->
                <div
                    class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Total Catatan
                            </p>
                            <h4
                                class="mt-1 text-2xl font-bold text-gray-800 dark:text-white"
                            >
                                {{ summaryStats.total_bimbingan }}
                            </h4>
                        </div>
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-light-50 text-blue-light-500 dark:bg-blue-light-500/10"
                        >
                            <v-icon name="hi-solid-clipboard-list" size="24" />
                        </div>
                    </div>
                    <div class="mt-3 flex items-center gap-1 text-xs">
                        <span class="text-blue-light-500 font-medium"
                            >Bimbingan Keseluruhan</span
                        >
                    </div>
                </div>
            </div>

            <ComponentCard title="Daftar Mahasiswa Bimbingan" class="w-full">
                <template #action>
                    <Badge color="info" size="md">
                        <v-icon name="fa-users" class="mr-1" scale="0.8" />
                        {{
                            mahasiswaBimbingan.total ??
                            mahasiswaBimbingan.data.length
                        }}
                        Mahasiswa
                    </Badge>
                </template>

                <!-- === FILTERS === -->
                <div
                    class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-4"
                >
                    <div class="flex flex-wrap items-center flex-1 gap-4">
                        <!-- Search -->
                        <div class="relative w-full max-w-xs">
                            <span
                                class="absolute -translate-y-1/2 left-3 top-1/2 text-gray-400"
                            >
                                <v-icon name="hi-solid-search" scale="0.9" />
                            </span>
                            <input
                                v-model="filterParams.search"
                                type="text"
                                placeholder="Cari Nama/NIM Mahasiswa..."
                                @keyup.enter="applyFilters"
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
                    <div class="max-w-full overflow-x-auto custom-scrollbar">
                        <table class="min-w-full">
                            <thead>
                                <tr
                                    class="border-b border-gray-100 dark:border-gray-700"
                                >
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider min-w-[30px]"
                                    >
                                        #
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider min-w-[120px]"
                                    >
                                        Periode
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider min-w-[200px]"
                                    >
                                        Nama / NIM
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider min-w-[200px]"
                                    >
                                        Instansi / Bidang
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center min-w-[150px]"
                                    >
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody
                                class="divide-y divide-gray-100 dark:divide-gray-800"
                            >
                                <tr
                                    v-for="(
                                        item, index
                                    ) in mahasiswaBimbingan.data"
                                    :key="item.id"
                                    class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors"
                                >
                                    <td
                                        class="px-6 py-4 text-sm whitespace-nowrap text-gray-600 dark:text-gray-400"
                                    >
                                        {{
                                            (mahasiswaBimbingan.from || 1) +
                                            index
                                        }}
                                    </td>
                                    <td
                                        class="px-6 py-4 text-sm whitespace-nowrap"
                                    >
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
                                    <td
                                        class="px-6 py-4 text-sm whitespace-nowrap"
                                    >
                                        <div class="flex flex-col">
                                            <span
                                                class="font-medium text-gray-800 dark:text-gray-200"
                                            >
                                                {{ item.mahasiswa?.nama }}
                                            </span>
                                            <span
                                                class="text-xs text-gray-500 mt-0.5"
                                            >
                                                {{ item.mahasiswa?.nim }}
                                            </span>
                                        </div>
                                    </td>
                                    <td
                                        class="px-6 py-4 text-sm whitespace-nowrap"
                                    >
                                        <div class="flex flex-col">
                                            <span
                                                class="font-medium text-gray-800 dark:text-gray-200 max-w-[250px] truncate"
                                                :title="item.nama_mitra"
                                            >
                                                {{ item.nama_mitra }}
                                            </span>
                                            <span
                                                class="text-xs text-gray-500 mt-0.5"
                                            >
                                                {{ item.jenis_bidang }}
                                            </span>
                                        </div>
                                    </td>
                                    <td
                                        class="px-6 py-4 text-sm text-center whitespace-nowrap"
                                    >
                                        <button
                                            @click="openDetailModal(item)"
                                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-brand-50 text-brand-500 hover:bg-brand-500 hover:text-white transition-all text-sm font-medium"
                                        >
                                            <v-icon
                                                name="hi-solid-eye"
                                                scale="0.9"
                                            />
                                            Lihat & Verifikasi
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="mahasiswaBimbingan.data.length === 0">
                                    <td
                                        colspan="5"
                                        class="py-8 text-center text-sm text-gray-500"
                                    >
                                        Belum ada mahasiswa bimbingan yang
                                        dibebankan.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div
                    class="flex justify-end mt-4"
                    v-if="mahasiswaBimbingan.data.length > 0"
                >
                    <PaginationWithText
                        :total-pages="mahasiswaBimbingan.last_page ?? 0"
                        :initial-page="mahasiswaBimbingan.current_page ?? 1"
                        @page-change="handlePageChange"
                    />
                </div>
            </ComponentCard>
        </div>

        <!-- === MODAL DETAIL & VERIFIKASI === -->
        <Modal
            v-if="isDetailModalOpen"
            @close="closeDetailModal"
            :fullScreenBackdrop="true"
        >
            <template #body>
                <div
                    class="relative w-full max-w-4xl bg-white rounded-3xl dark:bg-gray-900 overflow-hidden shadow-2xl m-4"
                >
                    <!-- Header -->
                    <div
                        class="px-8 py-6 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between bg-white dark:bg-gray-900"
                    >
                        <h4
                            class="text-xl font-bold text-gray-800 dark:text-white"
                        >
                            Riwayat Bimbingan Mahasiswa
                        </h4>
                        <button
                            @click="closeDetailModal"
                            class="p-2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition-colors"
                        >
                            <v-icon name="hi-solid-x" scale="1.2" />
                        </button>
                    </div>

                    <!-- Content -->
                    <div
                        class="p-8 max-h-[70vh] overflow-y-auto custom-scrollbar"
                    >
                        <!-- Student Profile -->
                        <ProfileCard
                            v-if="selectedStudent?.mahasiswa?.user"
                            :user="{
                                name: selectedStudent?.mahasiswa?.nama,
                                email: selectedStudent?.mahasiswa?.user?.email,
                            }"
                            user-role="Mahasiswa"
                            :user-photo-url="studentPhotoUrl"
                            :hide-actions="true"
                            class="bg-white dark:bg-white/[0.03] border-gray-100 dark:border-gray-800"
                        />

                        <!-- Mitra & Periode Details -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                            <!-- Mitra Details -->
                            <div
                                class="flex items-center gap-4 p-5 bg-brand-50/50 dark:bg-brand-500/5 rounded-2xl border border-brand-100 dark:border-brand-500/20"
                            >
                                <div
                                    class="size-12 rounded-xl bg-brand-500 text-white flex items-center justify-center shadow-lg shadow-brand-500/20 shrink-0"
                                >
                                    <v-icon
                                        name="hi-solid-office-building"
                                        scale="1.2"
                                    />
                                </div>
                                <div>
                                    <p
                                        class="text-[10px] font-semibold text-brand-600 dark:text-brand-400 uppercase tracking-wider"
                                    >
                                        Mitra Kerja Praktik
                                    </p>
                                    <h4
                                        class="text-lg font-bold text-gray-800 dark:text-white leading-tight mt-0.5"
                                    >
                                        {{ selectedStudent?.nama_mitra || '-' }}
                                    </h4>
                                </div>
                            </div>

                            <!-- Periode Details -->
                            <div
                                class="flex items-center gap-4 p-5 bg-success-50/50 dark:bg-success-500/5 rounded-2xl border border-success-100 dark:border-success-500/20"
                            >
                                <div
                                    class="size-12 rounded-xl bg-success-500 text-white flex items-center justify-center shadow-lg shadow-success-500/20 shrink-0"
                                >
                                    <v-icon
                                        name="hi-solid-calendar"
                                        scale="1.2"
                                    />
                                </div>
                                <div>
                                    <p
                                        class="text-[10px] font-semibold text-success-600 dark:text-success-400 uppercase tracking-wider"
                                    >
                                        Periode Aktif
                                    </p>
                                    <h4
                                        class="text-lg font-bold text-gray-800 dark:text-white leading-tight mt-0.5"
                                    >
                                        {{
                                            formatPeriodeLabel(
                                                selectedStudent?.periode,
                                            )
                                        }}
                                    </h4>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <h5
                                class="text-lg font-bold text-gray-800 dark:text-white flex items-center gap-2"
                            >
                                <v-icon
                                    name="hi-solid-clipboard-list"
                                    class="text-brand-500"
                                />
                                Catatan Bimbingan
                            </h5>

                            <!-- LOADING SPINNER -->
                            <div
                                v-if="isLoadingDetail"
                                class="flex flex-col items-center justify-center py-20"
                            >
                                <Spinner size="48" class="text-brand-500" />
                                <p
                                    class="mt-4 text-sm text-gray-500 font-medium"
                                >
                                    Sedang memuat riwayat bimbingan...
                                </p>
                            </div>

                            <template v-else>
                                <div
                                    v-if="bimbingans && bimbingans.length > 0"
                                    class="space-y-4"
                                >
                                    <div
                                        v-for="bimbingan in bimbingans"
                                        :key="bimbingan.id"
                                        class="p-6 rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-white/[0.03] transition-all hover:shadow-md"
                                    >
                                        <div
                                            class="flex flex-col sm:flex-row justify-between items-start gap-4"
                                        >
                                            <div class="flex-1">
                                                <div
                                                    class="flex items-center gap-3 mb-2"
                                                >
                                                    <Badge
                                                        color="primary"
                                                        variant="light"
                                                        size="sm"
                                                    >
                                                        {{
                                                            bimbingan.tanggal_bimbingan_formatted
                                                        }}
                                                    </Badge>
                                                    <Badge
                                                        :color="
                                                            mapTailAdminColor(
                                                                bimbingan.status_color,
                                                            )
                                                        "
                                                        size="sm"
                                                    >
                                                        {{
                                                            bimbingan.status_label
                                                        }}
                                                    </Badge>
                                                </div>
                                                <h6
                                                    class="font-bold text-gray-800 dark:text-white mb-2"
                                                >
                                                    Rangkuman:
                                                </h6>
                                                <p
                                                    class="text-sm text-gray-600 dark:text-gray-400 whitespace-pre-wrap leading-relaxed"
                                                >
                                                    {{ bimbingan.rangkuman }}
                                                </p>

                                                <template
                                                    v-if="bimbingan.keterangan"
                                                >
                                                    <h6
                                                        class="font-bold text-gray-800 dark:text-white mt-4 mb-2 text-xs uppercase tracking-wide"
                                                    >
                                                        Keterangan:
                                                    </h6>
                                                    <p
                                                        class="text-xs text-gray-500 dark:text-gray-500 italic"
                                                    >
                                                        {{
                                                            bimbingan.keterangan
                                                        }}
                                                    </p>
                                                </template>
                                                <template v-else>
                                                    <h6
                                                        class="font-bold text-gray-800 dark:text-white mt-4 mb-2 text-xs uppercase tracking-wide"
                                                    >
                                                        Keterangan:
                                                    </h6>
                                                    <p
                                                        class="text-xs text-gray-500 dark:text-gray-500 italic"
                                                    >
                                                        -
                                                    </p>
                                                </template>
                                            </div>

                                            <!-- Verification Action -->
                                            <div
                                                v-if="
                                                    bimbingan.status ===
                                                    'menunggu_persetujuan'
                                                "
                                                class="shrink-0"
                                            >
                                                <button
                                                    @click="
                                                        submitVerification(
                                                            bimbingan.id,
                                                        )
                                                    "
                                                    :disabled="isProcessing"
                                                    class="flex items-center gap-2 px-4 py-2 rounded-xl bg-success-500 text-white hover:bg-success-600 transition-all font-bold text-sm shadow-lg shadow-success-500/20"
                                                >
                                                    <v-icon
                                                        v-if="isProcessing"
                                                        name="fa-spinner"
                                                        animation="spin"
                                                    />
                                                    <v-icon
                                                        v-else
                                                        name="hi-solid-check-circle"
                                                    />
                                                    Setujui
                                                </button>
                                            </div>
                                            <div
                                                v-else
                                                class="shrink-0 text-success-500 bg-success-50 dark:bg-success-500/10 p-2 rounded-full"
                                                title="Telah Disetujui"
                                            >
                                                <v-icon
                                                    name="hi-solid-check-circle"
                                                    scale="1.5"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div
                                    v-else
                                    class="text-center py-20 bg-gray-50/50 dark:bg-white/[0.02] rounded-3xl border-2 border-dashed border-gray-100 dark:border-gray-800"
                                >
                                    <v-icon
                                        name="hi-solid-document-search"
                                        scale="3"
                                        class="text-gray-300 mb-4"
                                    />
                                    <p
                                        class="text-gray-500 dark:text-gray-400 italic"
                                    >
                                        Belum ada catatan bimbingan dari
                                        mahasiswa ini.
                                    </p>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div
                        class="px-8 py-6 border-t border-gray-100 dark:border-gray-800 flex justify-end bg-gray-50/50 dark:bg-white/[0.02]"
                    >
                        <Button variant="outline" @click="closeDetailModal"
                            >Tutup</Button
                        >
                    </div>
                </div>
            </template>
        </Modal>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { computed, onMounted } from 'vue'
import { Head } from '@inertiajs/vue3'

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageBreadcrumb from '@/Components/Common/PageBreadcrumb.vue'
import ComponentCard from '@/Components/ComponentCard.vue'
import Badge from '@/Components/Common/Badge.vue'
import Modal from '@/Components/Common/Modal.vue'
import Button from '@/Components/Common/Button.vue'
import Spinner from '@/Components/Common/Spinner.vue'
import DefaultDropdown from '@/Components/Common/DefaultDropdown.vue'
import PaginationWithText from '@/Components/PaginationWithText.vue'
import ProfileCard from '@/Components/ProfileCard.vue'

import { useVerifyBimbinganActions } from '@/Composables/Bimbingan/useVerifyBimbinganActions'
import { usePhotoUrl } from '@/Composables/usePhotoUrl'
import { mapTailAdminColor } from '@/Composables/useStatusHelpers'
import type {
    Periode,
    MahasiswaBimbinganItem,
    PeriodeOption,
    Bimbingan,
} from '@/types'

const props = defineProps<{
    mahasiswaBimbingan: {
        data: Array<MahasiswaBimbinganItem>
        links: Array<any>
        from?: number
        to?: number
        total?: number
        current_page?: number
        last_page?: number
    }
    summaryStats: {
        total_mahasiswa: number
        total_bimbingan: number
        menunggu: number
        disetujui: number
        periode_label: string
    }
    filters?: {
        search?: string
        tahun_akademik?: string
        semester?: string
    }
    allPeriodes?: Array<PeriodeOption>
    selectedPeriodeId?: number
    bimbingans?: Bimbingan[]
    selectedKpCaseId?: number | null
}>()

const {
    isProcessing,
    isLoadingDetail,
    isDetailModalOpen,
    selectedStudent,
    filterParams,
    hasActiveFilters,
    applyFilters,
    handlePageChange,
    openDetailModal,
    closeDetailModal,
    submitVerification,
} = useVerifyBimbinganActions({
    search: props.filters?.search || '',
    tahun_akademik: props.filters?.tahun_akademik || '',
    semester: props.filters?.semester || '',
})

onMounted(() => {
    if (props.selectedKpCaseId) {
        // Find student in data or load via modal logic
        const student = props.mahasiswaBimbingan.data.find(
            s => s.kp_case_id === props.selectedKpCaseId,
        )
        if (student) {
            openDetailModal(student)
        }
    }
})

const handlePeriodeSelect = (item: any) => {
    if (item.value === 'all') {
        filterParams.tahun_akademik = ''
        filterParams.semester = ''
    } else {
        const [tahun, semester] = item.value.split('|')
        filterParams.tahun_akademik = tahun
        filterParams.semester = semester
    }
    applyFilters()
}

const resetFilters = () => {
    filterParams.search = ''
    filterParams.tahun_akademik = ''
    filterParams.semester = ''
    applyFilters()
}

const { photoUrl: studentPhotoUrl } = usePhotoUrl(
    computed(() => selectedStudent.value?.mahasiswa?.user?.photo),
)

const periodeOptions = computed(() => {
    const opts = [{ label: 'Semua Periode', value: 'all' }]
    if (props.allPeriodes) {
        props.allPeriodes.forEach(p => {
            opts.push({
                label: p.label || '-',
                value: `${p.tahun_akademik}|${p.semester}`,
            })
        })
    }
    return opts
})

const selectedPeriodeLabel = computed(() => {
    if (!filterParams.tahun_akademik || !filterParams.semester)
        return 'Semua Periode'

    const selected = props.allPeriodes?.find(
        p =>
            p.tahun_akademik === filterParams.tahun_akademik &&
            p.semester === filterParams.semester,
    )
    return selected ? selected.label : 'Semua Periode'
})

const formatPeriodeLabel = (periode: Periode | null | undefined): string => {
    if (!periode) return '-'
    return `${periode.tahun_akademik} - ${periode.semester}`
}

const isPeriodeActive = (periode: Periode | null | undefined): boolean => {
    return periode?.status_periode === 'aktif'
}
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
