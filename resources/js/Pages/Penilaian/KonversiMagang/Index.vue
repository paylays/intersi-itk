<template>
    <Head title="Konversi Magang KP" />

    <AuthenticatedLayout>
        <PageBreadcrumb pageTitle="Monitoring Konversi Magang KP" />

        <!-- Action Bar -->
        <div
            class="flex flex-col gap-4 mb-6 md:flex-row md:items-center md:justify-between"
        >
            <div class="flex flex-wrap items-center flex-1 gap-4">
                <!-- Search -->
                <div class="relative w-full max-w-xs">
                    <span
                        class="absolute -translate-y-1/2 left-3 top-1/2 text-gray-400"
                    >
                        <v-icon name="hi-solid-search" scale="1.0" />
                    </span>
                    <input
                        v-model="filterParams.search"
                        type="text"
                        placeholder="Cari nama atau NIM mahasiswa..."
                        class="w-full py-2.5 pl-10 pr-4 text-sm bg-white border border-gray-200 rounded-lg dark:bg-gray-800 dark:border-gray-700 focus:ring-2 focus:ring-brand-500/10 focus:border-brand-500 transition-all dark:text-white"
                    />
                </div>

                <!-- Periode Filter -->
                <div class="relative">
                    <DefaultDropdown
                        :label="selectedPeriodeLabel"
                        :items="periodeDropdownOptions"
                        @select="handlePeriodeSelect"
                    />
                </div>

                <!-- Reset Filter -->
                <button
                    v-if="hasActiveFilters"
                    @click="resetFilters"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-error-500 hover:text-error-600 transition-colors"
                    title="Bersihkan semua filter"
                >
                    <v-icon name="hi-refresh" scale="0.9" />
                    Reset
                </button>
            </div>

            <!-- Tombol Tambah Konversi -->
            <div>
                <Button @click="openFormModal">
                    <template #startIcon>
                        <v-icon name="hi-solid-plus" />
                    </template>
                    Tambah Konversi
                </Button>
            </div>
        </div>

        <!-- Content Area -->
        <div v-if="konversiList.data.length > 0">
            <div
                class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]"
            >
                <div class="max-w-full overflow-x-auto custom-scrollbar">
                    <table class="min-w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="border-b border-gray-100 dark:border-gray-700"
                            >
                                <th
                                    class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider w-12 text-center"
                                >
                                    #
                                </th>
                                <th
                                    class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider"
                                >
                                    Mahasiswa
                                </th>
                                <th
                                    class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider"
                                >
                                    Periode
                                </th>
                                <th
                                    class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center"
                                >
                                    Status KP
                                </th>
                                <th
                                    class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center"
                                >
                                    Waktu Konversi
                                </th>
                                <th
                                    class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider"
                                >
                                    Catatan
                                </th>
                            </tr>
                        </thead>
                        <tbody
                            class="divide-y divide-gray-100 dark:divide-gray-700"
                        >
                            <tr
                                v-for="(item, index) in konversiList.data"
                                :key="item.id"
                                class="hover:bg-gray-50 dark:hover:bg-white/[0.02] transition-colors"
                            >
                                <td
                                    class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400 text-center"
                                >
                                    {{ (konversiList.from || 1) + index }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex items-center justify-center w-10 h-10 rounded-full bg-brand-50 text-brand-600 font-bold dark:bg-brand-500/20 dark:text-brand-300"
                                        >
                                            {{
                                                (
                                                    item.mahasiswa?.nama || '?'
                                                ).charAt(0)
                                            }}
                                        </div>
                                        <div>
                                            <p
                                                class="text-sm font-semibold text-gray-900 dark:text-white"
                                            >
                                                {{
                                                    item.mahasiswa?.nama || '-'
                                                }}
                                            </p>
                                            <p
                                                class="text-xs text-gray-500 dark:text-gray-400"
                                            >
                                                NIM:
                                                {{ item.mahasiswa?.nim || '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td
                                    class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300 whitespace-nowrap"
                                >
                                    {{ getPeriodeLabel(item.periode) }}
                                </td>
                                <td
                                    class="px-6 py-4 text-center whitespace-nowrap"
                                >
                                    <Badge
                                        :color="statusColor(item.status_kp)"
                                        size="sm"
                                        variant="light"
                                    >
                                        {{ statusLabel(item.status_kp) }}
                                    </Badge>
                                </td>
                                <td
                                    class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400 text-center whitespace-nowrap"
                                >
                                    {{ formatDate(item.konversi_magang_at) }}
                                </td>
                                <td
                                    class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400 max-w-[200px]"
                                >
                                    <span
                                        v-if="item.konversi_magang_note"
                                        class="line-clamp-2"
                                        :title="item.konversi_magang_note"
                                    >
                                        {{ item.konversi_magang_note }}
                                    </span>
                                    <span v-else class="italic">-</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-8 flex justify-end">
                <PaginationWithText
                    :total-pages="konversiList.last_page ?? 1"
                    :initial-page="konversiList.current_page ?? 1"
                    @page-change="handlePageChange"
                />
            </div>
        </div>

        <!-- Empty State -->
        <div
            v-else
            class="flex flex-col items-center justify-center p-12 mt-6 bg-white border border-gray-200 border-dashed rounded-2xl dark:bg-gray-800 dark:border-gray-700 text-center"
        >
            <div
                class="flex items-center justify-center w-16 h-16 mb-4 rounded-full bg-gray-50 dark:bg-gray-800 text-gray-400"
            >
                <v-icon name="hi-solid-document-report" scale="2" />
            </div>
            <h3
                class="mb-1 text-lg font-semibold text-gray-900 dark:text-white"
            >
                Belum ada data konversi magang
            </h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 max-w-sm">
                Data konversi magang KP belum tersedia atau tidak ada yang cocok
                dengan filter yang dipilih.
            </p>
            <button
                @click="openFormModal"
                class="mt-6 inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 transition-colors"
            >
                <v-icon name="hi-solid-plus" scale="0.9" />
                Tambah Konversi Sekarang
            </button>
        </div>

        <!-- ===== MODAL: FORM TAMBAH KONVERSI ===== -->
        <Modal
            v-if="isFormModalOpen"
            @close="closeFormModal"
            :fullScreenBackdrop="true"
        >
            <template #body>
                <div
                    class="relative w-full max-w-xl bg-white rounded-3xl dark:bg-gray-900 overflow-hidden shadow-2xl m-4"
                >
                    <!-- Accent bar -->
                    <div class="h-2 bg-brand-500"></div>

                    <div class="px-8 pb-10 pt-8">
                        <!-- Header -->
                        <div class="mb-8 flex items-start justify-between">
                            <div>
                                <h4
                                    class="text-xl font-bold text-gray-800 dark:text-white/90"
                                >
                                    Tambah Konversi Magang
                                </h4>
                                <p
                                    class="mt-1 text-sm text-gray-500 dark:text-gray-400"
                                >
                                    Input data mahasiswa yang melakukan konversi
                                    KP melalui magang.
                                </p>
                            </div>
                            <button
                                @click="closeFormModal"
                                class="flex size-8 items-center justify-center rounded-full bg-gray-50 text-gray-400 transition-colors hover:bg-gray-100 dark:bg-gray-800 dark:text-gray-500 dark:hover:text-gray-400"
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
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>
                        </div>

                        <!-- Form -->
                        <form
                            @submit.prevent="submitKonversi"
                            class="space-y-6"
                        >
                            <KonversiMagangForm
                                :form="form"
                                :periodes="periodes"
                            />

                            <div
                                class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100 dark:border-gray-800"
                            >
                                <Button
                                    variant="outline"
                                    type="button"
                                    @click="closeFormModal"
                                >
                                    Batal
                                </Button>
                                <Button
                                    variant="primary"
                                    type="submit"
                                    :disabled="form.processing"
                                    class="!px-6 font-bold"
                                >
                                    <v-icon
                                        v-if="form.processing"
                                        name="fa-spinner"
                                        animation="spin"
                                        class="mr-1"
                                    />
                                    {{
                                        form.processing
                                            ? 'Menyimpan...'
                                            : 'Simpan Konversi'
                                    }}
                                </Button>
                            </div>
                        </form>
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
import Button from '@/Components/Common/Button.vue'
import Badge from '@/Components/Common/Badge.vue'
import Modal from '@/Components/Common/Modal.vue'
import PaginationWithText from '@/Components/PaginationWithText.vue'
import DefaultDropdown from '@/Components/Common/DefaultDropdown.vue'
import KonversiMagangForm from '@/Components/Domain/Penilaian/KonversiMagangForm.vue'

import {
    useKonversiMagangActions,
    statusLabel,
    statusColor,
    formatDate,
} from '@/Composables/Penilaian/useKonversiMagangActions'

import type {
    PeriodeItem,
    KonversiItem,
} from '@/Composables/Penilaian/useKonversiMagangActions'

// ---------------------------------------------------------------------------
// Props
// ---------------------------------------------------------------------------

const props = defineProps<{
    konversiList: {
        data: KonversiItem[]
        from?: number
        current_page?: number
        last_page?: number
        links?: Array<{ url: string | null; label: string; active: boolean }>
    }
    periodes: PeriodeItem[]
    filters?: {
        search?: string
        periode_id?: string
    }
}>()

// ---------------------------------------------------------------------------
// Composable
// ---------------------------------------------------------------------------

const {
    form,
    isFormModalOpen,
    openFormModal,
    closeFormModal,
    submitKonversi,
    filterParams,
    hasActiveFilters,
    resetFilters,
    handlePageChange,
} = useKonversiMagangActions(props)

// ---------------------------------------------------------------------------
// Periode filter / dropdown
// ---------------------------------------------------------------------------

const periodeDropdownOptions = computed(() => {
    const opts = [{ label: 'Semua Periode', value: '' }]
    props.periodes.forEach(p => {
        opts.push({
            label: p.nama_periode || `${p.tahun_akademik} (${p.semester})`,
            value: String(p.id),
        })
    })
    return opts
})

const selectedPeriodeLabel = computed(() => {
    if (!filterParams.value.periode_id) return 'Semua Periode'
    const found = periodeDropdownOptions.value.find(
        opt => opt.value === filterParams.value.periode_id,
    )
    return found ? found.label : 'Semua Periode'
})

const handlePeriodeSelect = (item: { label: string; value: string }) => {
    filterParams.value.periode_id = item.value
}

// ---------------------------------------------------------------------------
// Helpers (passed to template)
// ---------------------------------------------------------------------------

const getPeriodeLabel = (periode?: KonversiItem['periode']): string => {
    if (!periode) return '-'
    return (
        periode.nama_periode ||
        `${periode.tahun_akademik || '-'} (${periode.semester || '-'})`
    )
}
</script>
