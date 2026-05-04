<template>
    <Head title="Data Dosen" />

    <AuthenticatedLayout>
        <PageBreadcrumb pageTitle="Data Dosen" />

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
                        placeholder="Cari nama, NIP, instansi..."
                        class="w-full py-2.5 pl-10 pr-4 text-sm bg-white border border-gray-200 rounded-lg dark:bg-gray-800 dark:border-gray-700 focus:ring-2 focus:ring-brand-500/10 focus:border-brand-500 transition-all dark:text-white"
                    />
                </div>

                <!-- Role Filter -->
                <div class="relative">
                    <DefaultDropdown
                        :label="selectedRoleLabel"
                        :items="roleFilterOptions"
                        @select="handleRoleSelect"
                    />
                </div>

                <!-- Reset -->
                <button
                    v-if="hasActiveFilters"
                    @click="resetFilters"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-error-500 hover:text-error-600 transition-colors"
                >
                    <v-icon name="hi-refresh" scale="0.9" />
                    Reset
                </button>
            </div>

            <div>
                <Button @click="openCreateModal">
                    <template #startIcon>
                        <v-icon name="hi-solid-plus" />
                    </template>
                    Tambah Dosen
                </Button>
            </div>
        </div>

        <!-- Content Area -->
        <div v-if="dosens.data.length > 0">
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
                                    Dosen
                                </th>
                                <th
                                    class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider"
                                >
                                    NIP
                                </th>
                                <th
                                    class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider"
                                >
                                    Prodi / Instansi
                                </th>
                                <th
                                    class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider"
                                >
                                    Role
                                </th>
                                <th
                                    class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider"
                                >
                                    Email
                                </th>
                                <th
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
                                v-for="(dosen, index) in dosens.data"
                                :key="dosen.id"
                                class="hover:bg-gray-50 dark:hover:bg-white/[0.02] transition-colors"
                            >
                                <td
                                    class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400 text-center"
                                >
                                    {{ (dosens.meta?.from || 1) + index }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex items-center justify-center w-10 h-10 rounded-full bg-brand-50 text-brand-600 font-bold dark:bg-brand-500/20 dark:text-brand-300"
                                        >
                                            {{
                                                (
                                                    dosen.nama_dosen || '?'
                                                ).charAt(0)
                                            }}
                                        </div>
                                        <p
                                            class="text-sm font-semibold text-gray-900 dark:text-white"
                                        >
                                            {{ dosen.nama_dosen }}
                                        </p>
                                    </div>
                                </td>
                                <td
                                    class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300 whitespace-nowrap font-mono"
                                >
                                    {{ dosen.nip || '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <Badge
                                        v-if="dosen.is_eksternal"
                                        color="warning"
                                        size="sm"
                                        variant="light"
                                    >
                                        {{ dosen.asal_instansi }}
                                    </Badge>
                                    <Badge
                                        v-else
                                        color="primary"
                                        size="sm"
                                        variant="light"
                                    >
                                        {{ dosen.prodi || '-' }}
                                    </Badge>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div
                                        v-if="dosen.user?.roles?.length"
                                        class="flex flex-wrap gap-1"
                                    >
                                        <Badge
                                            v-for="(role, rIdx) in dosen.user
                                                .roles"
                                            :key="rIdx"
                                            :color="getRoleColor(role.name)"
                                            size="sm"
                                            variant="light"
                                        >
                                            {{ formatRoleName(role.name) }}
                                        </Badge>
                                    </div>
                                    <span
                                        v-else
                                        class="text-sm text-gray-400 italic"
                                        >-</span
                                    >
                                </td>
                                <td
                                    class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300"
                                >
                                    {{ dosen.email }}
                                </td>
                                <td
                                    class="px-6 py-4 text-center whitespace-nowrap"
                                >
                                    <div
                                        class="flex items-center justify-center gap-2"
                                    >
                                        <button
                                            @click="openEditModal(dosen)"
                                            class="p-2 text-gray-400 transition-colors rounded-lg hover:text-brand-500"
                                            title="Edit"
                                        >
                                            <v-icon
                                                name="hi-solid-pencil"
                                                scale="0.9"
                                            />
                                        </button>
                                        <button
                                            @click="confirmDelete(dosen.id)"
                                            class="p-2 text-gray-400 transition-colors rounded-lg hover:text-red-500"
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

            <!-- Pagination -->
            <div class="mt-8 flex justify-end">
                <PaginationWithText
                    :total-pages="dosens.meta?.last_page ?? 1"
                    :initial-page="dosens.meta?.current_page ?? 1"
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
                <v-icon name="hi-solid-academic-cap" scale="2" />
            </div>
            <h3
                class="mb-1 text-lg font-semibold text-gray-900 dark:text-white"
            >
                Belum ada data dosen
            </h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 max-w-sm">
                Data dosen belum tersedia atau tidak ada yang cocok dengan
                pencarian Anda.
            </p>
            <button
                @click="openCreateModal"
                class="mt-6 inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 transition-colors"
            >
                <v-icon name="hi-solid-plus" scale="0.9" />
                Tambah Dosen
            </button>
        </div>

        <!-- ===== MODAL: FORM DOSEN ===== -->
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
                                    Silakan isi data dosen di bawah ini.
                                </p>
                            </div>
                            <button
                                @click="isFormModalOpen = false"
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

                        <form @submit.prevent="save" class="space-y-6">
                            <div
                                class="max-h-[65vh] overflow-y-auto px-1 custom-scrollbar"
                            >
                                <DosenForm :form="form" />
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
                                    <v-icon
                                        v-if="form.processing"
                                        name="fa-spinner"
                                        animation="spin"
                                        class="mr-1"
                                    />
                                    {{
                                        form.processing
                                            ? 'Menyimpan...'
                                            : 'Simpan Dosen'
                                    }}
                                </Button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>
        </Modal>

        <!-- ===== MODAL: HAPUS DOSEN ===== -->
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
                            Hapus Dosen?
                        </h4>
                        <p
                            class="text-sm leading-6 text-gray-500 dark:text-gray-400"
                        >
                            Apakah Anda yakin ingin menghapus data ini?
                            <br />
                            <span
                                class="text-red-500 text-xs mt-1 inline-block font-medium"
                            >
                                Data akun user terkait juga akan dihapus
                                permanen.
                            </span>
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
import { Head, router } from '@inertiajs/vue3'
import { debounce } from 'lodash'

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageBreadcrumb from '@/Components/Common/PageBreadcrumb.vue'
import Button from '@/Components/Common/Button.vue'
import Badge from '@/Components/Common/Badge.vue'
import Modal from '@/Components/Common/Modal.vue'
import PaginationWithText from '@/Components/PaginationWithText.vue'
import DefaultDropdown from '@/Components/Common/DefaultDropdown.vue'
import DosenForm from '@/Components/Domain/Dosen/DosenForm.vue'

import { useDosenActions } from '@/Composables/Master/useDosenActions'
import { Dosen } from '@/types'

const props = defineProps<{
    dosens: {
        data: Dosen[]
        links: Array<any>
        meta: {
            links: Array<any>
            from?: number
            current_page?: number
            last_page?: number
        }
    }
    filters?: { search?: string; role?: string }
}>()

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
} = useDosenActions()

// Filter state
const filterParams = ref({
    search: props.filters?.search || '',
    role: props.filters?.role || '',
})

const hasActiveFilters = computed(
    () => filterParams.value.search !== '' || filterParams.value.role !== '',
)

const resetFilters = () => {
    filterParams.value.search = ''
    filterParams.value.role = ''
}

watch(
    () => filterParams.value,
    debounce(newParams => {
        router.get(
            route('master.dosen.index'),
            { ...newParams },
            { preserveState: true, replace: true },
        )
    }, 500),
    { deep: true },
)

const handlePageChange = (page: number) => {
    router.get(
        route('master.dosen.index'),
        { ...filterParams.value, page },
        { preserveState: true, replace: true },
    )
}

// Role filter dropdown
const roleFilterOptions = [
    { label: 'Semua Role', value: '' },
    { label: 'Dosen', value: 'dosen' },
    { label: 'Tendik', value: 'tendik' },
    { label: 'Koorpro', value: 'koorpro' },
]

const selectedRoleLabel = computed(() => {
    const found = roleFilterOptions.find(
        opt => opt.value === filterParams.value.role,
    )
    return found ? found.label : 'Semua Role'
})

const handleRoleSelect = (item: { label: string; value: string }) => {
    filterParams.value.role = item.value
}

// Role display helpers
const getRoleColor = (
    roleName: string,
): 'success' | 'error' | 'warning' | 'primary' => {
    switch (roleName.toLowerCase()) {
        case 'dosen':
            return 'success'
        case 'koorpro':
            return 'error'
        case 'tendik':
            return 'warning'
        default:
            return 'primary'
    }
}

const formatRoleName = (roleName: string): string => {
    if (roleName === 'koorpro') return 'Koorpro'
    return roleName.charAt(0).toUpperCase() + roleName.slice(1)
}
</script>
