<template>
    <Head title="Panduan KP" />

    <AuthenticatedLayout>
        <PageBreadcrumb pageTitle="Panduan KP" />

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
                        placeholder="Cari judul panduan..."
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

            <div v-if="canManage">
                <Button @click="openCreateModal">
                    <template #startIcon>
                        <v-icon name="hi-solid-plus" />
                    </template>
                    Tambah Panduan
                </Button>
            </div>
        </div>

        <!-- Content Area -->
        <div v-if="panduanKps.data.length > 0">
            <!-- Management Table View -->
            <div
                v-if="canManage"
                class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]"
            >
                <div class="max-w-full overflow-x-auto custom-scrollbar">
                    <table class="min-w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="border-b border-gray-100 dark:border-gray-700"
                            >
                                <th
                                    class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider"
                                >
                                    Judul Panduan
                                </th>
                                <th
                                    class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center"
                                >
                                    Status
                                </th>
                                <th
                                    class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center"
                                >
                                    Terakhir Update
                                </th>
                                <th
                                    class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center"
                                >
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody
                            class="divide-y divide-gray-100 dark:divide-gray-700"
                        >
                            <tr
                                v-for="panduan in panduanKps.data"
                                :key="panduan.id"
                                class="hover:bg-gray-50 dark:hover:bg-white/[0.02] transition-colors"
                            >
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex items-center justify-center w-10 h-10 rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/10"
                                        >
                                            <DocsIcon class="w-5 h-5" />
                                        </div>
                                        <span
                                            class="text-theme-sm text-gray-900 dark:text-white"
                                            >{{ panduan.judul }}</span
                                        >
                                    </div>
                                </td>
                                <td
                                    class="px-6 py-4 text-center whitespace-nowrap"
                                >
                                    <Badge
                                        :color="getStatusColor(panduan.status)"
                                        size="sm"
                                    >
                                        {{ panduan.status_label }}
                                    </Badge>
                                </td>
                                <td
                                    class="px-6 py-4 text-center text-sm text-gray-500 whitespace-nowrap"
                                >
                                    {{ formatDateTime(panduan.updated_at) }}
                                </td>
                                <td
                                    class="px-6 py-4 text-right whitespace-nowrap"
                                >
                                    <div class="flex justify-center gap-2">
                                        <a
                                            v-if="panduan.file_url"
                                            :href="panduan.file_url"
                                            target="_blank"
                                            class="p-1.5 rounded-lg text-gray-400 hover:text-blue-light-500 hover:bg-blue-light-50 dark:hover:bg-blue-light-500/10 transition-colors"
                                            title="Lihat Lampiran"
                                        >
                                            <v-icon
                                                name="hi-solid-paper-clip"
                                                scale="0.9"
                                            />
                                        </a>
                                        <button
                                            @click="openEditModal(panduan)"
                                            class="p-1.5 rounded-lg text-gray-400 hover:text-warning-500 hover:bg-warning-50 dark:hover:bg-warning-500/10 transition-colors"
                                            title="Edit"
                                        >
                                            <v-icon
                                                name="hi-solid-pencil"
                                                scale="0.9"
                                            />
                                        </button>
                                        <button
                                            @click="confirmDelete(panduan.id)"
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

            <!-- Public Grid View -->
            <div v-else class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div
                    v-for="panduan in panduanKps.data"
                    :key="panduan.id"
                    class="group relative bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-lg transition-all dark:bg-gray-800 dark:border-gray-700"
                >
                    <div class="flex flex-col h-full">
                        <div class="flex items-start justify-between mb-4">
                            <div
                                class="flex items-center justify-center w-12 h-12 rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/10"
                            >
                                <DocsIcon class="w-6 h-6" />
                            </div>
                        </div>
                        <h3
                            class="mb-2 text-lg font-bold text-gray-900 dark:text-white group-hover:text-brand-500 transition-colors"
                        >
                            {{ panduan.judul }}
                        </h3>
                        <p
                            class="mb-6 text-sm text-gray-500 flex items-center gap-1"
                        >
                            <span>Terakhir diperbarui</span>
                            <span class="font-medium">{{
                                formatDateTime(panduan.updated_at)
                            }}</span>
                        </p>
                        <div class="mt-auto">
                            <a
                                v-if="panduan.file_url"
                                :href="panduan.file_url"
                                target="_blank"
                                class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-brand-500 bg-brand-50 rounded-lg hover:bg-brand-100 transition-colors dark:bg-brand-500/10 dark:hover:bg-brand-500/20"
                            >
                                <PaperclipIcon class="w-4 h-4" />
                                Lihat Panduan
                            </a>
                            <span v-else class="text-xs text-gray-400 italic"
                                >Tidak ada lampiran</span
                            >
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="canManage" class="mt-8 flex justify-end">
                <PaginationWithText
                    :total-pages="panduanKps.meta.last_page"
                    :initial-page="panduanKps.meta.current_page"
                    @page-change="handlePageChange"
                />
            </div>
        </div>

        <!-- Empty State -->
        <div
            v-else
            class="flex flex-col items-center justify-center py-20 bg-white border border-dashed border-gray-200 rounded-2xl dark:bg-gray-800/50 dark:border-gray-700"
        >
            <div
                class="flex items-center justify-center w-16 h-16 mb-4 rounded-full bg-gray-50 dark:bg-gray-800"
            >
                <v-icon
                    name="hi-solid-document-text"
                    class="w-8 h-8 text-gray-300"
                    scale="2"
                />
            </div>
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                Belum ada data panduan
            </h3>
            <p class="text-gray-500">
                Panduan Kerja Praktek akan muncul di sini setelah ditambahkan.
            </p>
            <div v-if="canManage" class="mt-6">
                <Button @click="openCreateModal" variant="outline">
                    <template #startIcon>
                        <v-icon name="hi-solid-plus" />
                    </template>
                    Tambah Panduan Sekarang
                </Button>
            </div>
        </div>

        <!-- Modals -->
        <Modal
            v-if="isFormModalOpen"
            @close="isFormModalOpen = false"
            :fullScreenBackdrop="true"
        >
            <template #body>
                <div
                    class="relative w-full max-w-2xl bg-white rounded-3xl dark:bg-gray-900 overflow-hidden shadow-2xl m-4"
                >
                    <div class="h-2 bg-brand-500"></div>
                    <div class="px-8 pb-10 pt-8">
                        <div class="mb-8 flex items-start justify-between">
                            <div>
                                <h4
                                    class="text-2xl font-bold text-gray-800 dark:text-white/90"
                                >
                                    {{ modalTitle }}
                                </h4>
                                <p
                                    class="mt-1 text-sm text-gray-500 dark:text-gray-400"
                                >
                                    Silakan isi detail panduan KP di bawah ini.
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
                            <div
                                class="max-h-[60vh] overflow-y-auto px-1 custom-scrollbar"
                            >
                                <PanduanKpForm
                                    :form="form"
                                    :status-options="statusOptions"
                                />
                            </div>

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
                                    class="!px-8 font-bold"
                                >
                                    {{
                                        form.processing
                                            ? 'Menyimpan...'
                                            : 'Simpan Panduan'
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
                                <TrashIcon class="w-10 h-10" />
                            </div>
                        </div>
                        <h4
                            class="mb-2 text-2xl font-bold text-gray-800 dark:text-white/90"
                        >
                            Hapus Panduan?
                        </h4>
                        <p
                            class="text-sm leading-6 text-gray-500 dark:text-gray-400"
                        >
                            Apakah Anda yakin ingin menghapus panduan ini?
                            Tindakan ini tidak dapat dibatalkan.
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
                                class="!bg-red-600 hover:!bg-red-700 text-white border-none"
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
import PanduanKpForm from '@/Components/Domain/SumberDaya/PanduanKpForm.vue'

// Icons
import TrashIcon from '@/Components/Icons/TrashIcon.vue'
import DocsIcon from '@/Components/Icons/DocsIcon.vue'
import PaperclipIcon from '@/Components/Icons/PaperclipIcon.vue'

import { usePanduanKpActions } from '@/Composables/SumberDaya/usePanduanKpActions'
import { useFormatDate } from '@/Composables/useFormatDate'

type PanduanKp = {
    id: number
    judul: string
    file_url?: string | null
    status: 'draft' | 'published' | 'archived'
    status_label?: string
    updated_at?: string
}

const props = defineProps<{
    panduanKps: {
        data: PanduanKp[]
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

const {
    form,
    modalTitle,
    isFormModalOpen,
    isDeleteModalOpen,
    openCreateModal,
    openEditModal,
    save,
    confirmDelete,
    destroy,
} = usePanduanKpActions()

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
            route('sumber-daya.panduan-kp.index'),
            { ...newParams },
            { preserveState: true, replace: true },
        )
    }, 500),
    { deep: true },
)

const { formatDateTime } = useFormatDate()

const handlePageChange = (page: number) => {
    router.get(
        route('sumber-daya.panduan-kp.index'),
        { ...filterParams.value, page },
        { preserveState: true, replace: true },
    )
}

const getStatusColor = (status: string) => {
    switch (status) {
        case 'published':
            return 'success'
        case 'draft':
            return 'warning'
        case 'archived':
            return 'error'
        default:
            return 'primary'
    }
}
</script>
