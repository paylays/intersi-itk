<template>
    <Head title="Verifikasi Dokumen Bimbingan" />

    <AuthenticatedLayout>
        <PageBreadcrumb pageTitle="Verifikasi Dokumen Mahasiswa Bimbingan" />

        <div class="space-y-6">
            <!-- === SUMMARY STATS CARDS === -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div
                    class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p
                                class="text-sm font-medium text-gray-500 dark:text-gray-400"
                            >
                                Total Mahasiswa
                            </p>
                            <h4
                                class="mt-1 text-2xl font-bold text-gray-800 dark:text-white"
                            >
                                {{ summaryCards.total }}
                            </h4>
                        </div>
                        <div
                            class="flex size-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/10"
                        >
                            <v-icon name="hi-solid-users" size="24" />
                        </div>
                    </div>

                    <div
                        class="mt-3.5 flex items-center gap-1 border-t border-gray-100 pt-3 dark:border-gray-800"
                    >
                        <span class="text-xs text-gray-500 dark:text-gray-400">
                            Periode:
                            <span
                                class="text-gray-700 dark:text-gray-200 font-medium"
                                >{{
                                    filterParams.tahun_akademik
                                        ? selectedPeriodeLabel
                                        : 'Semua'
                                }}</span
                            >
                        </span>
                    </div>
                </div>

                <div
                    class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p
                                class="text-sm font-medium text-gray-500 dark:text-gray-400"
                            >
                                Review Proposal
                            </p>
                            <h4
                                class="mt-1 text-2xl font-bold text-gray-800 dark:text-white"
                            >
                                {{ summaryCards.proposalWaiting }}
                            </h4>
                        </div>
                        <div
                            class="flex size-12 items-center justify-center rounded-xl bg-warning-50 text-warning-500 dark:bg-warning-500/10"
                        >
                            <v-icon name="hi-solid-clock" size="24" />
                        </div>
                    </div>

                    <div
                        class="mt-3.5 flex items-center gap-1 border-t border-gray-100 pt-3 dark:border-gray-800"
                    >
                        <span class="text-xs text-gray-500 dark:text-gray-400">
                            Periode:
                            <span
                                class="text-gray-700 dark:text-gray-200 font-medium"
                                >{{
                                    filterParams.tahun_akademik
                                        ? selectedPeriodeLabel
                                        : 'Semua'
                                }}</span
                            >
                        </span>
                    </div>
                </div>

                <div
                    class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p
                                class="text-sm font-medium text-gray-500 dark:text-gray-400"
                            >
                                Review Laporan
                            </p>
                            <h4
                                class="mt-1 text-2xl font-bold text-gray-800 dark:text-white"
                            >
                                {{ summaryCards.laporanWaiting }}
                            </h4>
                        </div>
                        <div
                            class="flex size-12 items-center justify-center rounded-xl bg-orange-50 text-orange-500 dark:bg-orange-500/10"
                        >
                            <v-icon name="hi-solid-clipboard-list" size="24" />
                        </div>
                    </div>

                    <div
                        class="mt-3.5 flex items-center gap-1 border-t border-gray-100 pt-3 dark:border-gray-800"
                    >
                        <span class="text-xs text-gray-500 dark:text-gray-400">
                            Periode:
                            <span
                                class="text-gray-700 dark:text-gray-200 font-medium"
                                >{{
                                    filterParams.tahun_akademik
                                        ? selectedPeriodeLabel
                                        : 'Semua'
                                }}</span
                            >
                        </span>
                    </div>
                </div>

                <div
                    class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p
                                class="text-sm font-medium text-gray-500 dark:text-gray-400"
                            >
                                Selesai
                            </p>
                            <h4
                                class="mt-1 text-2xl font-bold text-gray-800 dark:text-white"
                            >
                                {{
                                    summaryCards.proposalDone +
                                    summaryCards.laporanDone
                                }}
                            </h4>
                        </div>
                        <div
                            class="flex size-12 items-center justify-center rounded-xl bg-success-50 text-success-500 dark:bg-success-500/10"
                        >
                            <v-icon name="hi-solid-check-circle" size="24" />
                        </div>
                    </div>

                    <div
                        class="mt-3.5 flex items-center gap-1 border-t border-gray-100 pt-3 dark:border-gray-800"
                    >
                        <span class="text-xs text-gray-500 dark:text-gray-400">
                            Periode:
                            <span
                                class="text-gray-700 dark:text-gray-200 font-medium"
                                >{{
                                    filterParams.tahun_akademik
                                        ? selectedPeriodeLabel
                                        : 'Semua'
                                }}</span
                            >
                        </span>
                    </div>
                </div>
            </div>

            <!-- === TABLE LIST === -->
            <ComponentCard
                title="Tabel Pengajuan Dokumen Bimbingan"
                class="w-full"
            >
                <div
                    class="alert bg-blue-light-50 border border-blue-light-200 text-blue-light-800 rounded-lg p-3 mb-5 dark:bg-blue-light-900/10 dark:border-blue-light-800/20 dark:text-blue-light-300 text-sm"
                >
                    <v-icon name="hi-solid-information-circle" class="mr-1" />
                    Klik ikon mata untuk melihat riwayat aktivitas Proposal dan
                    Laporan mahasiswa bimbingan Anda.
                </div>

                <!-- === FILTERS & SEARCH === -->
                <div
                    class="flex flex-col gap-4 mb-8 md:flex-row md:items-center md:justify-between"
                >
                    <div class="flex flex-wrap items-center flex-1 gap-4">
                        <!-- Search -->
                        <div class="relative w-full max-w-xs">
                            <span
                                class="absolute -translate-y-1/2 left-3 top-1/2 text-gray-400"
                            >
                                <svg
                                    class="w-5 h-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                                    />
                                </svg>
                            </span>
                            <input
                                v-model="filterParams.search"
                                type="text"
                                placeholder="Cari Mhs, NIM, Mitra..."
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

                        <!-- Status Filter -->
                        <div class="relative z-20">
                            <DefaultDropdown
                                :label="selectedStatusLabel"
                                :items="statusOptions"
                                @select="handleStatusSelect"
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

                <div class="overflow-hidden">
                    <div class="max-w-full overflow-x-auto custom-scrollbar">
                        <table class="min-w-full">
                            <thead>
                                <tr
                                    class="border-b border-gray-100 dark:border-gray-700"
                                >
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider"
                                    >
                                        #
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center"
                                    >
                                        Periode
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider"
                                    >
                                        Mahasiswa
                                    </th>

                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center"
                                    >
                                        Status Proposal
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center"
                                    >
                                        Status Laporan
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center"
                                    >
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="(item, index) in verifications"
                                    :key="item.kp_case_id"
                                    class="border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-all"
                                    :class="{
                                        'bg-brand-50/20 dark:bg-brand-500/5':
                                            selectedKpCaseId ===
                                            item.kp_case_id,
                                    }"
                                >
                                    <td class="py-4 px-4 text-sm text-gray-400">
                                        {{ index + 1 }}
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <div
                                            class="flex items-center justify-center"
                                        >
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
                                                class="capitalize text-gray-800 dark:text-gray-200 font-medium text-sm"
                                            >
                                                {{
                                                    formatPeriodeLabel(
                                                        item.periode,
                                                    )
                                                }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex flex-col">
                                            <span
                                                class="text-sm font-bold text-gray-800 dark:text-white/90 leading-tight"
                                                >{{
                                                    item.mahasiswa?.nama
                                                }}</span
                                            >
                                            <span
                                                class="text-xs text-gray-500"
                                                >{{ item.mahasiswa?.nim }}</span
                                            >
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <Badge
                                            :color="
                                                getStatusColor(
                                                    item.active_proposal,
                                                )
                                            "
                                            variant="light"
                                            size="sm"
                                            >{{
                                                getDocStatusLabel(
                                                    item.active_proposal,
                                                )
                                            }}</Badge
                                        >
                                        <div
                                            class="text-[10px] text-gray-400 mt-1 truncate max-w-[120px] mx-auto"
                                        >
                                            {{
                                                getDocStatusDetail(
                                                    item.active_proposal,
                                                )
                                            }}
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <Badge
                                            :color="
                                                getStatusColor(item.laporan)
                                            "
                                            variant="light"
                                            size="sm"
                                            >{{
                                                getDocStatusLabel(item.laporan)
                                            }}</Badge
                                        >
                                        <div
                                            class="text-[10px] text-gray-400 mt-1 truncate max-w-[120px] mx-auto"
                                        >
                                            {{
                                                getDocStatusDetail(item.laporan)
                                            }}
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <div
                                            class="flex items-center justify-center gap-1"
                                        >
                                            <!-- Tombol Lihat Riwayat -->
                                            <button
                                                @click="
                                                    loadActivities(
                                                        selectedKpCaseId ===
                                                            item.kp_case_id
                                                            ? null
                                                            : item.kp_case_id,
                                                    )
                                                "
                                                class="p-2 transition-colors rounded-lg hover:text-brand-500"
                                                :class="[
                                                    selectedKpCaseId ===
                                                    item.kp_case_id
                                                        ? 'bg-brand-50 text-brand-500 dark:bg-brand-500/10'
                                                        : 'text-gray-400',
                                                ]"
                                                :title="
                                                    selectedKpCaseId ===
                                                    item.kp_case_id
                                                        ? 'Tutup Riwayat'
                                                        : 'Lihat Riwayat'
                                                "
                                            >
                                                <v-icon
                                                    :name="
                                                        selectedKpCaseId ===
                                                        item.kp_case_id
                                                            ? 'hi-solid-eye-off'
                                                            : 'hi-solid-eye'
                                                    "
                                                    scale="0.9"
                                                />
                                            </button>

                                            <button
                                                @click="openReviewModal(item)"
                                                class="p-2 text-gray-400 hover:text-brand-500 transition-colors rounded-lg hover:bg-brand-50 dark:hover:bg-brand-500/10"
                                                title="Review"
                                            >
                                                <v-icon
                                                    name="hi-solid-search"
                                                    scale="0.8"
                                                />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr
                                    v-if="
                                        !verifications ||
                                        verifications.length === 0
                                    "
                                >
                                    <td
                                        colspan="6"
                                        class="py-12 text-center text-gray-400 italic"
                                    >
                                        Data mahasiswa tidak ditemukan.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </ComponentCard>

            <!-- === ACTIVITY HISTORY (Below Table) === -->
            <div
                class="grid grid-cols-1 gap-6 md:grid-cols-2 animate-fade-in-down mt-8"
            >
                <!-- Riwayat Verifikasi Proposal -->
                <ActivityCard
                    :activities="kpActivity"
                    mode="verifikasi-proposal"
                >
                    <template #title="{ resolvedTitle }">
                        {{ resolvedTitle }}
                        <template v-if="selectedKpCaseId && selectedData">
                            -
                            <span class="text-brand-500">
                                {{ selectedData.mahasiswa?.nama || '-' }}
                            </span>
                        </template>
                    </template>
                    <template #subtitle> (UTC+8) </template>
                    <template #action v-if="selectedKpCaseId">
                        <button
                            @click="loadActivities(null)"
                            class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300"
                            title="Tutup Riwayat"
                        >
                            <v-icon name="hi-solid-x" />
                        </button>
                    </template>
                </ActivityCard>

                <!-- Riwayat Verifikasi Laporan -->
                <ActivityCard
                    :activities="kpActivity"
                    mode="verifikasi-laporan"
                >
                    <template #title="{ resolvedTitle }">
                        {{ resolvedTitle }}
                        <template v-if="selectedKpCaseId && selectedData">
                            -
                            <span class="text-brand-500">
                                {{ selectedData.mahasiswa?.nama || '-' }}
                            </span>
                        </template>
                    </template>
                    <template #subtitle> (UTC+8) </template>
                    <template #action v-if="selectedKpCaseId">
                        <button
                            @click="loadActivities(null)"
                            class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300"
                            title="Tutup Riwayat"
                        >
                            <v-icon name="hi-solid-x" />
                        </button>
                    </template>
                </ActivityCard>
            </div>
        </div>

        <!-- MODALS (Review) -->
        <Modal
            v-if="isReviewModalOpen"
            @close="isReviewModalOpen = false"
            :fullScreenBackdrop="true"
        >
            <template #body>
                <div
                    class="relative w-full max-w-4xl bg-white rounded-3xl dark:bg-gray-900 overflow-hidden shadow-2xl m-4"
                >
                    <div class="h-2 bg-brand-500 w-full"></div>
                    <div
                        class="p-6 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between bg-white dark:bg-gray-900"
                    >
                        <h3 class="text-xl font-bold dark:text-white">
                            Review Dokumen
                        </h3>
                        <button
                            @click="isReviewModalOpen = false"
                            class="p-2 text-gray-400 hover:text-gray-600 transition-colors"
                        >
                            <v-icon name="hi-solid-x" scale="1.2" />
                        </button>
                    </div>
                    <div
                        class="p-6 max-h-[75vh] overflow-y-auto custom-scrollbar"
                    >
                        <!-- Student Profile -->
                        <ProfileCard
                            v-if="selectedData?.mahasiswa?.user"
                            :user="{
                                name: selectedData?.mahasiswa?.nama,
                                email: selectedData?.mahasiswa?.user?.email,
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
                                class="flex flex-col justify-between p-5 bg-brand-50/50 dark:bg-brand-500/5 rounded-2xl border border-brand-100 dark:border-brand-500/20"
                            >
                                <div class="flex items-center gap-4">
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
                                            {{
                                                selectedData?.active_proposal
                                                    ?.mitra?.nama_mitra ||
                                                'Belum Ditentukan'
                                            }}
                                        </h4>
                                    </div>
                                </div>
                                <div
                                    v-if="
                                        selectedData?.active_proposal?.mitra
                                            ?.alamat_mitra
                                    "
                                    class="mt-4 pt-4 border-l-0 border-t border-brand-100 dark:border-brand-500/10"
                                >
                                    <p
                                        class="text-[10px] text-gray-500 dark:text-gray-400 mb-1 flex items-center gap-1"
                                    >
                                        <v-icon
                                            name="hi-solid-location-marker"
                                            scale="0.8"
                                        />
                                        Alamat Mitra
                                    </p>
                                    <p
                                        class="text-xs font-medium text-gray-700 dark:text-gray-300 line-clamp-2"
                                    >
                                        {{
                                            selectedData?.active_proposal?.mitra
                                                ?.alamat_mitra
                                        }}
                                    </p>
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
                                                selectedData?.periode,
                                            )
                                        }}
                                    </h4>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-8">
                            <PanelProposal
                                :proposals="selectedData?.proposals_history"
                                role="dosen"
                            />
                            <PanelLaporan
                                :laporan="selectedData?.laporan"
                                role="dosen"
                            />
                        </div>
                    </div>
                    <div
                        class="p-4 border-t border-gray-100 dark:border-gray-800 flex justify-end"
                    >
                        <Button
                            variant="outline"
                            @click="isReviewModalOpen = false"
                            >Tutup Review</Button
                        >
                    </div>
                </div>
            </template>
        </Modal>
    </AuthenticatedLayout>
</template>

<script setup>
import { computed, ref, watch, reactive } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import { debounce } from 'lodash'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageBreadcrumb from '@/Components/Common/PageBreadcrumb.vue'
import ComponentCard from '@/Components/ComponentCard.vue'
import Modal from '@/Components/Common/Modal.vue'
import Badge from '@/Components/Common/Badge.vue'
import Button from '@/Components/Common/Button.vue'
import DefaultDropdown from '@/Components/Common/DefaultDropdown.vue'
import ActivityCard from '@/Components/ActivityCard.vue'
import ProfileCard from '@/Components/ProfileCard.vue'
import PanelProposal from '../Partials/PanelProposal.vue'
import PanelLaporan from '../Partials/PanelLaporan.vue'
import { usePhotoUrl } from '@/Composables/usePhotoUrl'

const props = defineProps({
    verifications: Array,
    kpActivity: Array,
    selectedKpCaseId: Number,
    filters: Object,
    periodes: Array,
})

const selectedData = ref(null)

// --- Filtering Logic ---
const filterParams = reactive({
    search: props.filters?.search || '',
    status: props.filters?.status || '',
    tahun_akademik: props.filters?.tahun_akademik || '',
    semester: props.filters?.semester || '',
})

const handleFilter = debounce(() => {
    router.get(
        route('kp.verifikasi.dokumen.index'),
        { ...filterParams },
        { preserveState: true, replace: true },
    )
}, 500)

const resetFilters = () => {
    filterParams.search = ''
    filterParams.status = ''
    filterParams.tahun_akademik = ''
    filterParams.semester = ''
}

const handlePeriodeSelect = item => {
    if (item.value === 'all') {
        filterParams.tahun_akademik = ''
        filterParams.semester = ''
    } else {
        const [tahun, semester] = item.value.split('|')
        filterParams.tahun_akademik = tahun
        filterParams.semester = semester
    }
}

const handleStatusSelect = item => {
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

const periodeOptions = computed(() => {
    const options = [{ label: 'Semua Periode', value: 'all' }]
    if (props.periodes) {
        props.periodes.forEach(p => {
            options.push({
                label: `${p.tahun_akademik} - ${p.semester}`,
                value: `${p.tahun_akademik}|${p.semester}`,
            })
        })
    }
    return options
})

const statusOptions = [
    { label: 'Semua Status', value: '' },
    { label: 'Menunggu Review', value: 'waiting' },
    { label: 'Selesai', value: 'approved' },
    { label: 'Ditolak', value: 'rejected' },
]

const selectedPeriodeLabel = computed(() => {
    if (!filterParams.tahun_akademik) return 'Pilih Periode'
    return `${filterParams.tahun_akademik} - ${filterParams.semester}`
})

const selectedStatusLabel = computed(() => {
    const found = statusOptions.find(o => o.value === filterParams.status)
    return found ? found.label : 'Pilih Status'
})

watch(filterParams, () => {
    handleFilter()
})

watch(
    () => props.filters,
    newFilters => {
        if (newFilters) {
            filterParams.search = newFilters.search || ''
            filterParams.status = newFilters.status || ''
            filterParams.tahun_akademik = newFilters.tahun_akademik || ''
            filterParams.semester = newFilters.semester || ''
        }
    },
    { deep: true },
)

// --- Modal States ---
const isReviewModalOpen = ref(false)

const { photoUrl: studentPhotoUrl } = usePhotoUrl(
    computed(() => selectedData.value?.mahasiswa?.user?.photo),
)

watch(
    () => [props.verifications, props.selectedKpCaseId],
    () => {
        const records = Array.isArray(props.verifications)
            ? props.verifications
            : []

        if (!records.length) {
            selectedData.value = null
            return
        }

        const matched = records.find(
            item => Number(item.kp_case_id) === Number(props.selectedKpCaseId),
        )

        if (matched) {
            selectedData.value = matched
        } else {
            selectedData.value = null
        }
    },
    { immediate: true },
)

const summaryCards = computed(() => {
    const records = Array.isArray(props.verifications)
        ? props.verifications
        : []

    const isApproved = doc => doc?.status_dosen === 'approved'
    const hasDoc = doc => !!doc && Object.keys(doc).length > 0

    return {
        total: records.length,
        proposalDone: records.filter(item => isApproved(item.active_proposal))
            .length,
        proposalWaiting: records.filter(
            item =>
                hasDoc(item.active_proposal) &&
                !isApproved(item.active_proposal),
        ).length,
        laporanDone: records.filter(item => isApproved(item.laporan)).length,
        laporanWaiting: records.filter(
            item => hasDoc(item.laporan) && !isApproved(item.laporan),
        ).length,
    }
})

const getDocStatusLabel = doc => {
    if (!doc || Object.keys(doc).length === 0) return 'Belum Upload'
    if (doc.status_dosen === 'approved') return 'Selesai'
    if (doc.status_dosen === 'rejected') return 'Ditolak'
    return 'Menunggu Review'
}

const getDocStatusDetail = doc => {
    if (!doc || Object.keys(doc).length === 0) return 'Belum diunggah'
    if (doc.status_dosen === 'approved') return 'Sudah disetujui'
    if (doc.status_dosen === 'rejected') return 'Perlu perbaikan'
    return 'Menunggu pemeriksaan'
}

const getStatusColor = doc => {
    if (!doc || Object.keys(doc).length === 0) return 'light'
    if (doc.status_dosen === 'approved') return 'success'
    if (doc.status_dosen === 'rejected') return 'error'
    return 'warning'
}

const openReviewModal = data => {
    selectedData.value = data
    isReviewModalOpen.value = true
}

const loadActivities = kpCaseId => {
    router.get(
        route('kp.verifikasi.dokumen.index'),
        { ...filterParams, kp_case_id: kpCaseId },
        {
            preserveScroll: true,
            preserveState: true,
            only: ['kpActivity', 'selectedKpCaseId', 'verifications'],
        },
    )
}

const formatPeriodeLabel = periode => {
    if (!periode) return '-'
    return `${periode.tahun_akademik} ${periode.semester ? periode.semester : ''}`
}

const isPeriodeActive = periode => {
    return periode?.status_periode === 'aktif'
}
</script>
