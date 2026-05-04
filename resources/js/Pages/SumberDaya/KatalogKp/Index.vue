<template>
    <Head title="Katalog KP" />

    <AuthenticatedLayout>
        <PageBreadcrumb pageTitle="Katalog KP" />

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
                        placeholder="Cari nama, NIM, mitra, atau judul..."
                        class="w-full py-2.5 pl-10 pr-4 text-sm bg-white border border-gray-200 rounded-lg dark:bg-gray-800 dark:border-gray-700 focus:ring-2 focus:ring-brand-500/10 focus:border-brand-500 transition-all dark:text-white"
                    />
                </div>

                <!-- Status Filter -->
                <div v-if="canManage" class="relative">
                    <DefaultDropdown
                        :label="selectedStatusLabel"
                        :items="allStatusOptions"
                        @select="handleStatusSelect"
                    />
                </div>
            </div>

            <div v-if="canManage" class="flex gap-3">
                <button
                    @click="openImportModal"
                    class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-success-700 bg-success-50 border border-success-100 rounded-xl hover:bg-success-100 dark:bg-success-500/10 dark:text-success-400 dark:border-success-500/20 dark:hover:bg-success-500/20 transition-all active:scale-95 shadow-theme-xs"
                >
                    <v-icon name="hi-solid-upload" scale="0.9" />
                    Import Katalog
                </button>

                <button
                    @click="sync"
                    class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-blue-light-600 bg-blue-light-50 border border-blue-light-100 rounded-xl hover:bg-blue-light-100 dark:bg-blue-light-500/10 dark:text-blue-light-400 dark:border-blue-light-500/20 dark:hover:bg-blue-light-500/20 transition-all active:scale-95 shadow-theme-xs"
                >
                    <v-icon name="hi-solid-refresh" scale="0.9" />
                    Sync
                </button>
            </div>
        </div>

        <!-- Content Area -->
        <div v-if="katalogKps.data.length > 0">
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
                                    Judul & Mitra KP
                                </th>
                                <th
                                    class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider"
                                >
                                    Bidang
                                </th>
                                <th
                                    v-if="canManage"
                                    class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center"
                                >
                                    Status
                                </th>
                                <th
                                    v-if="canManage"
                                    class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center w-28"
                                >
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody
                            class="divide-y divide-gray-100 dark:divide-gray-700"
                        >
                            <tr
                                v-for="(katalog, index) in katalogKps.data"
                                :key="katalog.id"
                                class="hover:bg-gray-50 dark:hover:bg-white/[0.02] transition-colors"
                            >
                                <td
                                    class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400 text-center"
                                >
                                    {{ (katalogKps.meta?.from || 1) + index }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex items-center justify-center w-10 h-10 rounded-full bg-brand-50 text-brand-600 font-bold dark:bg-brand-500/20 dark:text-brand-300"
                                        >
                                            {{
                                                katalog.nama_mahasiswa.charAt(0)
                                            }}
                                        </div>
                                        <div>
                                            <p
                                                class="text-sm font-semibold text-gray-900 dark:text-white"
                                            >
                                                {{ katalog.nama_mahasiswa }}
                                            </p>
                                            <p
                                                class="text-xs text-gray-500 dark:text-gray-400"
                                            >
                                                {{ katalog.nim }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p
                                        class="text-theme-sm font-medium text-gray-900 dark:text-white max-w-md truncate"
                                        :title="katalog.judul_kp"
                                    >
                                        {{ katalog.judul_kp }}
                                    </p>
                                    <p
                                        class="text-xs text-gray-500 flex items-center gap-1 mt-1"
                                    >
                                        <svg
                                            class="w-3.5 h-3.5"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                                            />
                                        </svg>
                                        {{
                                            katalog.mitra_kp ||
                                            'Tidak ada mitra'
                                        }}
                                    </p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="text-sm text-gray-600 dark:text-gray-300"
                                    >
                                        {{ katalog.jenis_bidang || '-' }}
                                    </span>
                                </td>
                                <td
                                    v-if="canManage"
                                    class="px-6 py-4 text-center whitespace-nowrap"
                                >
                                    <Badge
                                        :color="getStatusColor(katalog.status)"
                                        size="sm"
                                    >
                                        {{ katalog.status_label }}
                                    </Badge>
                                </td>
                                <td
                                    v-if="canManage"
                                    class="px-6 py-4 text-center whitespace-nowrap"
                                >
                                    <div
                                        class="flex items-center justify-center gap-2"
                                    >
                                        <button
                                            @click="openEditModal(katalog)"
                                            class="p-1.5 rounded-lg text-gray-400 hover:text-warning-500 hover:bg-warning-50 dark:hover:bg-warning-500/10 transition-colors"
                                            title="Edit"
                                        >
                                            <v-icon
                                                name="hi-solid-pencil"
                                                scale="0.9"
                                            />
                                        </button>
                                        <button
                                            @click="confirmDelete(katalog.id)"
                                            class="p-1.5 rounded-lg text-gray-400 hover:text-error-500 hover:bg-error-50 dark:hover:bg-error-500/10 transition-colors"
                                            title="Hapus"
                                        >
                                            <v-icon
                                                name="hi-solid-trash"
                                                scale="0.9"
                                            />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination (Manager Only as discussed in PanduanKp) -->
            <div
                v-if="katalogKps.data.length > 0 && canManage"
                class="mt-8 flex justify-end"
            >
                <PaginationWithText
                    :total-pages="katalogKps.meta.last_page"
                    :initial-page="katalogKps.meta.current_page"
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
                <v-icon name="hi-solid-folder" scale="2" />
            </div>
            <h3
                class="mb-1 text-lg font-semibold text-gray-900 dark:text-white"
            >
                Belum ada Katalog KP
            </h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 max-w-sm">
                Katalog KP masih kosong atau tidak ada data yang cocok dengan
                pencarian Anda.
            </p>
            <button
                v-if="canManage"
                @click="sync"
                class="mt-6 inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 transition-colors"
            >
                <v-icon name="hi-solid-refresh" scale="0.9" />
                Sync Sekarang
            </button>
        </div>

        <!-- Modals -->
        <Modal
            v-if="isFormModalOpen"
            @close="isFormModalOpen = false"
            :fullScreenBackdrop="true"
        >
            <template #body>
                <div
                    class="relative w-full max-w-md bg-white rounded-3xl dark:bg-gray-900 overflow-hidden shadow-2xl m-4"
                >
                    <div class="h-2 bg-brand-500"></div>
                    <div class="px-8 pb-10 pt-8">
                        <div class="mb-8 flex items-start justify-between">
                            <div>
                                <h4
                                    class="text-xl font-bold text-gray-800 dark:text-white/90"
                                >
                                    {{ modalTitle }}
                                </h4>
                                <p
                                    class="mt-1 text-sm text-gray-500 dark:text-gray-400"
                                >
                                    Ubah visibilitas katalog KP.
                                </p>
                            </div>
                            <button
                                @click="isFormModalOpen = false"
                                class="flex size-8 items-center justify-center rounded-full bg-gray-50 text-gray-400 transition-colors dark:bg-gray-800 dark:text-gray-500 dark:hover:text-gray-400"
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

                        <form @submit.prevent="save" class="space-y-6">
                            <KatalogKpForm
                                :form="form"
                                :status-options="statusOptions"
                            />

                            <div
                                class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100 dark:border-gray-800"
                            >
                                <Button
                                    variant="outline"
                                    type="button"
                                    @click="isFormModalOpen = false"
                                >
                                    Batal
                                </Button>
                                <Button
                                    variant="primary"
                                    type="submit"
                                    :disabled="form.processing"
                                    class="!px-6 font-bold"
                                >
                                    {{
                                        form.processing
                                            ? 'Menyimpan...'
                                            : 'Simpan'
                                    }}
                                </Button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>
        </Modal>

        <Modal
            v-if="isDeleteModalOpen"
            @close="isDeleteModalOpen = false"
            :fullScreenBackdrop="true"
        >
            <template #body>
                <div
                    class="relative w-full max-w-md bg-white rounded-3xl dark:bg-gray-900 overflow-hidden shadow-2xl m-4 p-8"
                >
                    <div class="text-center">
                        <div class="flex justify-center mb-6">
                            <div
                                class="flex items-center justify-center bg-red-50 dark:bg-red-500/15 text-red-600 rounded-full size-20"
                            >
                                <v-icon name="hi-solid-trash" scale="2" />
                            </div>
                        </div>
                        <h4
                            class="mb-2 text-2xl font-bold text-gray-800 dark:text-white/90"
                        >
                            Hapus Katalog?
                        </h4>
                        <p
                            class="text-sm leading-6 text-gray-500 dark:text-gray-400"
                        >
                            Apakah Anda yakin ingin menghapus data katalog ini?
                            Data yang terhapus juga bisa disinkronisasi ulang
                            nantinya.
                        </p>

                        <div
                            class="flex items-center justify-center w-full gap-3 mt-8"
                        >
                            <Button
                                variant="outline"
                                @click="isDeleteModalOpen = false"
                            >
                                Batal
                            </Button>
                            <Button
                                class="bg-red-600 hover:bg-red-700 text-white border-none"
                                :disabled="form.processing"
                                @click="destroy"
                            >
                                Ya, Hapus
                            </Button>
                        </div>
                    </div>
                </div>
            </template>
        </Modal>

        <!-- ===== MODAL: IMPORT KATALOG ===== -->
        <Modal
            v-if="isImportModalOpen"
            @close="isImportModalOpen = false"
            :fullScreenBackdrop="true"
        >
            <template #body>
                <div
                    class="relative w-full max-w-md bg-white rounded-3xl dark:bg-gray-900 overflow-hidden shadow-2xl m-4 p-8"
                >
                    <div class="mb-6 flex items-start justify-between">
                        <div>
                            <h4
                                class="text-xl font-bold text-gray-800 dark:text-white/90"
                            >
                                Import Katalog KP
                            </h4>
                            <p
                                class="mt-1 text-sm text-gray-500 dark:text-gray-400"
                            >
                                Pilih file Excel (.xlsx) atau CSV.
                                <a
                                    :href="
                                        route('sumber-daya.katalog-kp.template')
                                    "
                                    class="text-brand-500 hover:underline font-medium block mt-1"
                                >
                                    Unduh Template Excel
                                </a>
                            </p>
                        </div>
                        <button
                            @click="isImportModalOpen = false"
                            class="flex size-8 items-center justify-center rounded-full bg-gray-50 text-gray-400 transition-colors hover:bg-gray-100 dark:bg-gray-800 dark:text-gray-500 dark:hover:text-gray-400"
                        >
                            <v-icon name="hi-solid-x" />
                        </button>
                    </div>

                    <form @submit.prevent="submitImport" class="space-y-6">
                        <div
                            class="p-4 border-2 border-dashed border-gray-200 rounded-xl dark:border-gray-700"
                        >
                            <input
                                type="file"
                                @input="
                                    importForm.file =
                                        ($event.target as HTMLInputElement)
                                            .files?.[0] || null
                                "
                                accept=".xlsx, .xls, .csv"
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100"
                            />
                            <div
                                v-if="importForm.errors.file"
                                class="text-xs text-red-500 mt-2"
                            >
                                {{ importForm.errors.file }}
                            </div>
                        </div>

                        <div
                            class="bg-blue-50 dark:bg-blue-500/10 p-4 rounded-xl text-xs text-blue-700 dark:text-blue-300"
                        >
                            <p class="font-bold mb-1">Catatan Penting:</p>
                            <p>
                                Pastikan format kolom sesuai dengan template
                                yang disediakan untuk menghindari kegagalan
                                import data legacy.
                            </p>
                        </div>

                        <div
                            class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800"
                        >
                            <Button
                                variant="outline"
                                type="button"
                                @click="isImportModalOpen = false"
                            >
                                Batal
                            </Button>
                            <Button
                                variant="primary"
                                type="submit"
                                :disabled="
                                    importForm.processing || !importForm.file
                                "
                                class="!px-6"
                            >
                                <v-icon
                                    v-if="importForm.processing"
                                    name="fa-spinner"
                                    animation="spin"
                                    class="mr-1"
                                />
                                {{
                                    importForm.processing
                                        ? 'Mengimpor...'
                                        : 'Mulai Import'
                                }}
                            </Button>
                        </div>
                    </form>
                </div>
            </template>
        </Modal>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { Head, usePage, router } from '@inertiajs/vue3'
import { debounce } from 'lodash'

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageBreadcrumb from '@/Components/Common/PageBreadcrumb.vue'
import Button from '@/Components/Common/Button.vue'
import Badge from '@/Components/Common/Badge.vue'
import Modal from '@/Components/Common/Modal.vue'
import PaginationWithText from '@/Components/PaginationWithText.vue'
import DefaultDropdown from '@/Components/Common/DefaultDropdown.vue'
import KatalogKpForm from '@/Components/Domain/SumberDaya/KatalogKpForm.vue'

// Icons
// import TrashIcon from '@/Components/TailAdmin/icons/TrashIcon.vue'

import { useKatalogKpActions } from '@/Composables/SumberDaya/useKatalogKpActions'

type KatalogKp = {
    id: number
    nama_mahasiswa: string
    nim: string
    mitra_kp?: string | null
    judul_kp: string
    jenis_bidang?: string | null
    status: 'published' | 'archived'
    status_label?: string
}

const props = defineProps<{
    katalogKps: {
        data: KatalogKp[]
        links: Array<any>
        meta: {
            links: Array<any>
            from?: number
            current_page: number
            last_page: number
            per_page: number
            total: number
        }
    }
    filters?: { search?: string; status?: string }
    statusOptions: Array<{ value: string; label: string }>
}>()

const page = usePage<any>()
const roles = computed<string[]>(() => page.props.auth?.roles || [])
const canManage = computed(() =>
    roles.value.some((role: string) => ['koorpro', 'tendik'].includes(role)),
)

const importInput = ref<HTMLInputElement | null>(null)

const {
    form,
    importForm,
    modalTitle,
    isFormModalOpen,
    isDeleteModalOpen,
    isImportModalOpen,
    openEditModal,
    openImportModal,
    save,
    confirmDelete,
    destroy,
    sync,
    importExcel,
    submitImport,
} = useKatalogKpActions()

// Removed legacy triggerImportPicker and onImportFileChange as they are replaced by the modal workflow

const filterParams = ref({
    search: props.filters?.search || '',
    status: props.filters?.status || '',
})

const allStatusOptions = computed(() => [
    { label: 'Semua Status', value: '' },
    ...props.statusOptions,
])

const selectedStatusLabel = computed(() => {
    const selected = allStatusOptions.value.find(
        opt => opt.value === filterParams.value.status,
    )
    return selected ? selected.label : 'Semua Status'
})

const handleStatusSelect = (item: any) => {
    filterParams.value.status = item.value
}

// Search & Filter Logic
watch(
    () => filterParams.value,
    debounce(newParams => {
        router.get(
            route('sumber-daya.katalog-kp.index'),
            { ...newParams },
            { preserveState: true, replace: true },
        )
    }, 500),
    { deep: true },
)

const handlePageChange = (page: number) => {
    router.get(
        route('sumber-daya.katalog-kp.index'),
        { ...filterParams.value, page },
        { preserveState: true, replace: true },
    )
}

const getStatusColor = (status: string) => {
    switch (status) {
        case 'published':
            return 'success'
        case 'archived':
            return 'error'
        default:
            return 'primary'
    }
}
</script>
