<template>
    <Head title="Manajemen Periode KP" />

    <AuthenticatedLayout :title="'Manajemen Periode KP'">
        <PageBreadcrumb pageTitle="Manajemen Periode KP" />

        <!-- === HEADER ACTION === -->
        <div class="flex flex-col gap-3 mb-6">
            <Alert
                variant="info"
                title="Manajemen Periode & Jadwal KP"
                message="Kelola periode aktif dan atur rentang waktu untuk setiap jenis jadwal kegiatan Kerja Praktik di sini."
            />
            <div class="flex justify-center">
                <button
                    @click="openPeriodeCreateModal"
                    class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600 transition-colors shadow-sm"
                >
                    <v-icon name="hi-solid-plus" scale="0.9" />
                    Tambah Periode
                </button>
            </div>
        </div>

        <!-- === EMPTY STATE === -->
        <div
            v-if="!periodes || periodes.length === 0"
            class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] p-16 text-center"
        >
            <div
                class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800 mb-4"
            >
                <v-icon
                    name="hi-solid-calendar"
                    class="text-gray-400"
                    scale="1.5"
                />
            </div>
            <h4
                class="text-base font-semibold text-gray-700 dark:text-gray-200 mb-1"
            >
                Belum ada periode KP
            </h4>
            <p class="text-sm text-gray-400 mb-5">
                Tambahkan periode untuk mulai mengatur jadwal kegiatan KP.
            </p>
            <button
                @click="openPeriodeCreateModal"
                class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600 transition-colors"
            >
                <v-icon name="hi-solid-plus" scale="0.9" />
                Tambah Periode Pertama
            </button>
        </div>

        <!-- === LIST PERIODE === -->
        <div v-else class="space-y-4">
            <div
                v-for="(periode, index) in periodes"
                :key="periode.id"
                class="rounded-2xl border bg-white dark:bg-white/[0.03] overflow-hidden transition-all"
                :class="
                    periode.status_periode === 'aktif'
                        ? 'border-success-200 dark:border-success-500/30'
                        : 'border-gray-200 dark:border-gray-800'
                "
            >
                <!-- Periode Header -->
                <div
                    class="flex items-center justify-between px-6 py-4 cursor-pointer select-none"
                    :class="
                        periode.status_periode === 'aktif'
                            ? 'bg-success-50/50 dark:bg-success-500/[0.05]'
                            : 'bg-gray-50/70 dark:bg-white/[0.02]'
                    "
                    @click="togglePeriode(index)"
                >
                    <!-- Left: Info -->
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl"
                            :class="
                                periode.status_periode === 'aktif'
                                    ? 'bg-success-100 dark:bg-success-500/20 text-success-600'
                                    : 'bg-gray-100 dark:bg-gray-800 text-gray-400'
                            "
                        >
                            <v-icon name="hi-solid-calendar" scale="1" />
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3
                                    class="text-sm font-semibold text-gray-800 dark:text-white/90"
                                >
                                    Tahun Akademik
                                    {{ periode.tahun_akademik }} —
                                    {{
                                        periode.semester
                                            .charAt(0)
                                            .toUpperCase() +
                                        periode.semester.slice(1)
                                    }}
                                </h3>
                                <Badge
                                    :color="
                                        periode.status_periode === 'aktif'
                                            ? 'success'
                                            : 'error'
                                    "
                                    variant="light"
                                    size="sm"
                                >
                                    {{ periode.status_periode.toUpperCase() }}
                                </Badge>
                            </div>
                            <p class="text-xs text-gray-400 mt-0.5">
                                {{ periode.jadwal_kps?.length || 0 }}
                                jadwal terdaftar
                            </p>
                        </div>
                    </div>

                    <!-- Right: Actions + Toggle -->
                    <div class="flex items-center gap-2">
                        <!-- Edit Periode -->
                        <button
                            @click.stop="openPeriodeEditModal(periode)"
                            class="p-1.5 rounded-lg text-gray-400 hover:text-warning-500 hover:bg-warning-50 dark:hover:bg-warning-500/10 transition-colors"
                            title="Edit Periode"
                        >
                            <v-icon name="hi-solid-pencil" scale="0.85" />
                        </button>
                        <!-- Hapus Periode -->
                        <button
                            @click.stop="openPeriodeDeleteModal(periode.id)"
                            class="p-1.5 rounded-lg text-gray-400 hover:text-error-500 hover:bg-error-50 dark:hover:bg-error-500/10 transition-colors"
                            title="Hapus Periode"
                        >
                            <v-icon name="hi-solid-trash" scale="0.85" />
                        </button>
                        <!-- Chevron Toggle -->
                        <div
                            class="p-1.5 rounded-lg text-gray-400 transition-transform duration-200"
                            :class="
                                openPeriodeIndex === index
                                    ? 'rotate-180'
                                    : 'rotate-0'
                            "
                        >
                            <v-icon name="hi-solid-chevron-down" scale="0.85" />
                        </div>
                    </div>
                </div>

                <!-- Periode Body (Accordion) -->
                <div v-show="openPeriodeIndex === index">
                    <div
                        class="border-t border-gray-100 dark:border-gray-800 px-6 py-5"
                    >
                        <!-- KONDISI A: Periode NONAKTIF -->
                        <div
                            v-if="periode.status_periode === 'nonaktif'"
                            class="flex flex-col items-center justify-center py-10 rounded-xl border border-dashed border-gray-200 dark:border-gray-700"
                        >
                            <div
                                class="flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800 mb-3"
                            >
                                <v-icon
                                    name="hi-solid-ban"
                                    class="text-gray-400"
                                    scale="1.2"
                                />
                            </div>
                            <h5
                                class="text-sm font-semibold text-gray-600 dark:text-gray-300 mb-1"
                            >
                                Periode Nonaktif
                            </h5>
                            <p
                                class="text-xs text-gray-400 mb-4 text-center max-w-xs"
                            >
                                Jadwal tidak dapat dilihat atau diatur pada
                                periode yang dinonaktifkan. Aktifkan periode
                                untuk melanjutkan.
                            </p>
                            <button
                                @click="openPeriodeEditModal(periode)"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-success-300 bg-success-50 px-4 py-2 text-sm font-medium text-success-600 hover:bg-success-100 dark:border-success-500/30 dark:bg-success-500/10 dark:text-success-400 transition-colors"
                            >
                                <v-icon
                                    name="hi-solid-check-circle"
                                    scale="0.9"
                                />
                                Aktifkan Periode
                            </button>
                        </div>

                        <!-- KONDISI B: Periode AKTIF -->
                        <div v-else>
                            <!-- Sub-header: Jadwal  -->
                            <div class="flex items-center justify-start mb-4">
                                <div>
                                    <h4
                                        class="text-sm font-semibold text-gray-700 dark:text-gray-200"
                                    >
                                        Daftar Jadwal
                                    </h4>
                                    <p class="text-xs text-gray-400">
                                        Atur tanggal dan status masing-masing
                                        jadwal
                                    </p>
                                </div>
                            </div>

                            <!-- Jadwal Kosong -->
                            <div
                                v-if="!periode.jadwal_kps?.length"
                                class="flex flex-col items-center justify-center py-8 rounded-xl border border-dashed border-gray-200 dark:border-gray-700"
                            >
                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800 mb-2"
                                >
                                    <v-icon
                                        name="hi-solid-calendar"
                                        class="text-gray-400"
                                        scale="1"
                                    />
                                </div>
                                <p class="text-sm text-gray-400 mb-3">
                                    Belum ada jadwal yang diatur
                                </p>
                                <button
                                    @click="openJadwalCreateModal(periode.id)"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-brand-300 bg-brand-50 px-3 py-1.5 text-xs font-medium text-brand-600 hover:bg-brand-100 dark:border-brand-500/30 dark:bg-brand-500/10 dark:text-brand-400 transition-colors"
                                >
                                    <v-icon name="hi-solid-plus" scale="0.8" />
                                    Tambah Jadwal Pertama
                                </button>
                            </div>

                            <!-- Grid Jadwal -->
                            <div
                                v-else
                                class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3"
                            >
                                <div
                                    v-for="jadwal in periode.jadwal_kps"
                                    :key="jadwal.id"
                                    class="relative rounded-xl border p-4 transition-all"
                                    :class="
                                        jadwal.status_jadwal === 'aktif'
                                            ? 'border-brand-200 dark:border-brand-500/25 bg-brand-50/30 dark:bg-brand-500/[0.04]'
                                            : 'border-gray-200 dark:border-gray-700 bg-white dark:bg-white/[0.02]'
                                    "
                                >
                                    <!-- Jadwal Header -->
                                    <div
                                        class="flex items-start justify-between mb-3"
                                    >
                                        <div class="flex-1 min-w-0 pr-2">
                                            <h5
                                                class="text-sm font-semibold text-gray-800 dark:text-white/90 truncate"
                                                :title="jadwal.jenis_jadwal"
                                            >
                                                {{ jadwal.jenis_jadwal }}
                                            </h5>
                                        </div>
                                        <!-- Badge Status Waktu -->
                                        <Badge
                                            v-if="
                                                jadwal.status_jadwal ===
                                                    'aktif' &&
                                                isDateActive(
                                                    jadwal.tgl_buka,
                                                    jadwal.tgl_tutup,
                                                )
                                            "
                                            color="success"
                                            variant="light"
                                            size="sm"
                                        >
                                            Berlangsung
                                        </Badge>
                                        <Badge
                                            v-else-if="
                                                isDatePast(jadwal.tgl_tutup)
                                            "
                                            color="light"
                                            variant="light"
                                            size="sm"
                                        >
                                            Telah Lewat
                                        </Badge>
                                        <Badge
                                            v-else-if="
                                                isDateFuture(jadwal.tgl_buka)
                                            "
                                            color="warning"
                                            variant="light"
                                            size="sm"
                                        >
                                            Akan Datang
                                        </Badge>
                                        <Badge
                                            v-else
                                            color="light"
                                            variant="light"
                                            size="sm"
                                        >
                                            Belum Dibuka
                                        </Badge>
                                    </div>

                                    <!-- Tanggal -->
                                    <div
                                        class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400 mb-4"
                                    >
                                        <v-icon
                                            name="hi-solid-calendar"
                                            class="text-gray-400 shrink-0"
                                            scale="0.8"
                                        />
                                        <span>
                                            {{
                                                formatDate(jadwal.tgl_buka) ||
                                                '—'
                                            }}
                                        </span>
                                        <span
                                            class="text-gray-300 dark:text-gray-600"
                                            >s/d</span
                                        >
                                        <span>
                                            {{
                                                formatDate(jadwal.tgl_tutup) ||
                                                '—'
                                            }}
                                        </span>
                                    </div>

                                    <!-- Jadwal Footer: Status + Aksi -->
                                    <div
                                        class="flex items-center justify-between pt-3 border-t border-gray-100 dark:border-gray-700"
                                    >
                                        <!-- Status Badge Sistem -->
                                        <Badge
                                            :color="
                                                jadwal.status_jadwal === 'aktif'
                                                    ? 'success'
                                                    : 'error'
                                            "
                                            variant="light"
                                            size="sm"
                                        >
                                            {{
                                                jadwal.status_jadwal === 'aktif'
                                                    ? 'Aktif'
                                                    : 'Nonaktif'
                                            }}
                                        </Badge>

                                        <!-- Tombol Atur -->
                                        <button
                                            @click="openJadwalEditModal(jadwal)"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-2.5 py-1.5 text-xs font-medium text-gray-600 dark:text-gray-300 hover:border-brand-300 hover:text-brand-600 dark:hover:border-brand-500/50 dark:hover:text-brand-400 transition-colors"
                                        >
                                            <v-icon
                                                name="hi-solid-cog"
                                                scale="0.75"
                                            />
                                            Atur
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL TAMBAH/EDIT PERIODE -->
        <Modal
            v-if="isPeriodeModalOpen"
            @close="isPeriodeModalOpen = false"
            :fullScreenBackdrop="true"
        >
            <template #body>
                <PeriodeForm
                    :form="periodeActions.form"
                    :modal-title="periodeActions.modalTitle.value"
                    @close="isPeriodeModalOpen = false"
                    @save="periodeActions.save()"
                />
            </template>
        </Modal>

        <!-- MODAL HAPUS PERIODE -->
        <Modal
            v-if="isPeriodeDeleteModalOpen"
            @close="isPeriodeDeleteModalOpen = false"
            :fullScreenBackdrop="true"
        >
            <template #body>
                <div
                    class="relative w-full max-w-md bg-white rounded-3xl dark:bg-gray-900 overflow-hidden shadow-2xl m-4 p-8"
                >
                    <div class="text-center">
                        <div class="flex justify-center mb-6">
                            <div
                                class="flex items-center justify-center bg-error-50 dark:bg-error-500/15 text-error-500 rounded-full size-20"
                            >
                                <v-icon name="hi-solid-trash" scale="2" />
                            </div>
                        </div>
                        <h4
                            class="mb-2 text-xl font-bold text-gray-800 dark:text-white/90"
                        >
                            Hapus Periode?
                        </h4>
                        <p
                            class="text-sm leading-6 text-gray-500 dark:text-gray-400"
                        >
                            Apakah Anda yakin ingin menghapus periode
                            <strong class="text-gray-800 dark:text-gray-200">
                                {{
                                    getPeriodeById(
                                        periodeActions.deleteId.value,
                                    )?.tahun_akademik
                                }}
                                —
                                {{
                                    getPeriodeById(
                                        periodeActions.deleteId.value,
                                    )?.semester
                                }} </strong
                            >?
                            <br />
                            <span
                                class="text-error-500 text-xs mt-2 inline-block"
                            >
                                *Semua data jadwal terkait juga akan dihapus
                                secara permanen.
                            </span>
                        </p>
                        <div
                            class="flex items-center justify-center w-full gap-3 mt-8"
                        >
                            <Button
                                variant="outline"
                                @click="isPeriodeDeleteModalOpen = false"
                            >
                                Batal
                            </Button>
                            <Button
                                class="!bg-error-500 hover:!bg-error-600 text-white border-none"
                                @click="periodeActions.destroy()"
                            >
                                Ya, Hapus
                            </Button>
                        </div>
                    </div>
                </div>
            </template>
        </Modal>

        <!-- MODAL TAMBAH/EDIT JADWAL -->
        <Modal
            v-if="isJadwalModalOpen"
            @close="isJadwalModalOpen = false"
            :fullScreenBackdrop="true"
        >
            <template #body>
                <JadwalForm
                    :form="jadwalActions.form"
                    :modal-title="jadwalActions.modalTitle.value"
                    :flatpickr-config="flatpickrConfig"
                    @close="isJadwalModalOpen = false"
                    @save="jadwalActions.save()"
                />
            </template>
        </Modal>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { Head } from '@inertiajs/vue3'

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageBreadcrumb from '@/Components/Common/PageBreadcrumb.vue'
import Modal from '@/Components/Common/Modal.vue'
import Badge from '@/Components/Common/Badge.vue'
import Button from '@/Components/Common/Button.vue'
import Alert from '@/Components/Common/Alert.vue'
import PeriodeForm from '@/Components/Domain/PeriodeKP/PeriodeForm.vue'
import JadwalForm from '@/Components/Domain/PeriodeKP/JadwalForm.vue'

import { usePeriodeActions } from '@/Composables/Periode/usePeriodeActions'
import { useJadwalActions } from '@/Composables/Periode/useJadwalActions'
import { useFormatDate } from '@/Composables/useFormatDate'

import { Periode } from '@/types'

// ===========================
// Flatpickr Config
// ===========================
const flatpickrConfig = {
    dateFormat: 'Y-m-d',
    altInput: true,
    altFormat: 'j F Y',
    static: true,
    position: 'auto left',
    locale: {
        months: {
            shorthand: [
                'Jan',
                'Feb',
                'Mar',
                'Apr',
                'Mei',
                'Jun',
                'Jul',
                'Agu',
                'Sep',
                'Okt',
                'Nov',
                'Des',
            ] as [
                string,
                string,
                string,
                string,
                string,
                string,
                string,
                string,
                string,
                string,
                string,
                string,
            ],
            longhand: [
                'Januari',
                'Februari',
                'Maret',
                'April',
                'Mei',
                'Juni',
                'Juli',
                'Agustus',
                'September',
                'Oktober',
                'November',
                'Desember',
            ] as [
                string,
                string,
                string,
                string,
                string,
                string,
                string,
                string,
                string,
                string,
                string,
                string,
            ],
        },
        weekdays: {
            shorthand: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as [
                string,
                string,
                string,
                string,
                string,
                string,
                string,
            ],
            longhand: [
                'Minggu',
                'Senin',
                'Selasa',
                'Rabu',
                'Kamis',
                'Jumat',
                'Sabtu',
            ] as [string, string, string, string, string, string, string],
        },
    },
}

// ===========================
// Props
// ===========================
const props = defineProps<{
    periodes: Periode[]
}>()

// ===========================
// Modal State (TailAdmin v-if pattern)
// ===========================
const isPeriodeModalOpen = ref(false)
const isPeriodeDeleteModalOpen = ref(false)
const isJadwalModalOpen = ref(false)

// Adapter: membuat objek yang kompatibel dengan interface useModal
// agar composable bisa memanggil openModal/closeModal tanpa Bootstrap
const periodeModalAdapter = {
    openModal: (id: string) => {
        if (id === 'baseModal') isPeriodeModalOpen.value = true
    },
    closeModal: (id: string) => {
        if (id === 'baseModal') isPeriodeModalOpen.value = false
    },
}

const periodeDeleteModalAdapter = {
    openModal: (id: string) => {
        if (id === 'deleteModal') isPeriodeDeleteModalOpen.value = true
    },
    closeModal: (id: string) => {
        if (id === 'deleteModal') isPeriodeDeleteModalOpen.value = false
    },
}

const jadwalModalAdapter = {
    openModal: (id: string) => {
        if (id === 'jadwalModal') isJadwalModalOpen.value = true
    },
    closeModal: (id: string) => {
        if (id === 'jadwalModal') isJadwalModalOpen.value = false
    },
}

const jadwalDeleteModalAdapter = {
    openModal: (_id: string) => {},
    closeModal: (_id: string) => {},
}

// ===========================
// Composables
// ===========================
const periodeActions = usePeriodeActions(
    periodeModalAdapter,
    periodeDeleteModalAdapter,
)
const jadwalActions = useJadwalActions(
    jadwalModalAdapter,
    jadwalDeleteModalAdapter,
)
const { formatDate, isDateActive, isDatePast, isDateFuture } = useFormatDate()

// ===========================
// Accordion State
// ===========================
const initialIndex = props.periodes.findIndex(p => p.status_periode === 'aktif')
const openPeriodeIndex = ref<number | null>(
    initialIndex >= 0 ? initialIndex : props.periodes.length > 0 ? 0 : null,
)

const togglePeriode = (index: number) => {
    openPeriodeIndex.value = openPeriodeIndex.value === index ? null : index
}

// ===========================
// Helper
// ===========================
const getPeriodeById = (id: number | null) => {
    return props.periodes.find(p => p.id === id)
}

// ===========================
// Modal Openers (wrapper)
// ===========================
const openPeriodeCreateModal = () => {
    periodeActions.openCreateModal()
}

const openPeriodeEditModal = (periode: Periode) => {
    periodeActions.openEditModal(periode)
}

const openPeriodeDeleteModal = (id: number) => {
    periodeActions.confirmDelete(id)
}

const openJadwalCreateModal = (periodeId: number) => {
    jadwalActions.openCreateModal(periodeId)
}

const openJadwalEditModal = (jadwal: any) => {
    jadwalActions.openEditModal(jadwal)
}
</script>
