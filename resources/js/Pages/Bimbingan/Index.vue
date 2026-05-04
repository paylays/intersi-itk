<template>
    <Head title="Bimbingan" />

    <AuthenticatedLayout>
        <PageBreadcrumb pageTitle="Bimbingan" />

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
            <!-- LEFT COLUMN: Riwayat Bimbingan & Profile Mahasiswa -->
            <div class="xl:col-span-2 space-y-6">
                <!-- Profile Card Mahasiswa -->
                <ProfileCard
                    :user="currentUser"
                    user-role="Mahasiswa"
                    :user-photo-url="currentUserPhotoUrl"
                    :hide-actions="true"
                    class="bg-white dark:bg-white/[0.03]"
                />

                <!-- Riwayat Bimbingan Card -->
                <div
                    class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]"
                >
                    <!-- Table Header -->
                    <div
                        class="flex flex-col gap-4 px-5 mb-4 sm:flex-row sm:items-center sm:justify-between sm:px-6"
                    >
                        <div>
                            <h3
                                class="text-lg font-semibold text-gray-800 dark:text-white/90"
                            >
                                Riwayat Bimbingan
                            </h3>
                        </div>
                        <div v-if="canAddBimbingan">
                            <!-- Tambah Bimbingan Button -->
                            <Button
                                size="sm"
                                variant="outline"
                                @click="openCreateModal"
                                class="!rounded-lg h-[42px] px-6"
                            >
                                <OhVueIcon name="hi-solid-plus" class="mr-2" />
                                Tambah Bimbingan
                            </Button>
                        </div>
                    </div>

                    <!-- Warnings -->
                    <div v-if="!canAddBimbingan" class="px-5 mb-4 sm:px-6">
                        <Alert
                            variant="warning"
                            title="Perhatian!"
                            :message="
                                props.error ||
                                'Anda belum dapat menambahkan catatan bimbingan karena dosen pembimbing belum ditentukan atau di-publish.'
                            "
                        />
                    </div>

                    <!-- Table Content -->
                    <div class="overflow-hidden">
                        <div
                            class="max-w-full px-5 overflow-x-auto custom-scrollbar"
                        >
                            <table class="min-w-full">
                                <thead>
                                    <tr
                                        class="border-gray-200 border-y dark:border-gray-700"
                                    >
                                        <th
                                            scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400 w-12"
                                        >
                                            #
                                        </th>
                                        <th
                                            scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400 min-w-[120px]"
                                        >
                                            Tanggal
                                        </th>
                                        <th
                                            scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400 min-w-[225px]"
                                        >
                                            Rangkuman & Keterangan
                                        </th>
                                        <th
                                            scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-center text-theme-sm dark:text-gray-400 w-32"
                                        >
                                            Status
                                        </th>
                                        <th
                                            scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-center text-theme-sm dark:text-gray-400 w-24"
                                        >
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody
                                    class="divide-y divide-gray-200 dark:divide-gray-700"
                                >
                                    <tr
                                        v-for="(
                                            item, index
                                        ) in paginatedBimbingans"
                                        :key="item.id"
                                        class="transition-colors hover:bg-gray-50 dark:hover:bg-white/[0.02]"
                                    >
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <span
                                                class="text-sm text-gray-500 dark:text-gray-400"
                                                >{{
                                                    (currentPage - 1) *
                                                        itemsPerPage +
                                                    index +
                                                    1
                                                }}</span
                                            >
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div
                                                class="text-sm text-gray-800 dark:text-white/90"
                                            >
                                                {{
                                                    item.tanggal_bimbingan_formatted
                                                }}
                                            </div>
                                        </td>
                                        <td
                                            class="px-4 py-4 cursor-pointer"
                                            @click="showDetail(item)"
                                        >
                                            <div class="space-y-1">
                                                <p
                                                    class="text-sm font-medium text-gray-800 dark:text-white/90 line-clamp-2"
                                                >
                                                    {{ item.rangkuman }}
                                                </p>
                                                <p
                                                    v-if="item.keterangan"
                                                    class="text-xs text-gray-500 dark:text-gray-400 italic"
                                                >
                                                    Ket: {{ item.keterangan }}
                                                </p>
                                            </div>
                                        </td>
                                        <td
                                            class="px-4 py-4 whitespace-nowrap text-center"
                                        >
                                            <Badge
                                                :color="
                                                    mapTailAdminColor(
                                                        item.status_color,
                                                    )
                                                "
                                                size="sm"
                                            >
                                                {{ item.status_label }}
                                            </Badge>
                                        </td>
                                        <td class="px-4 py-4 text-center">
                                            <div
                                                class="flex items-center justify-center gap-3"
                                            >
                                                <!-- Detail Button -->
                                                <button
                                                    class="text-gray-500 hover:text-brand-500 transition-colors"
                                                    title="Lihat Detail"
                                                    @click="showDetail(item)"
                                                >
                                                    <v-icon
                                                        name="hi-solid-eye"
                                                        scale="0.9"
                                                    />
                                                </button>

                                                <!-- Action block -->
                                                <template v-if="item.can_edit">
                                                    <button
                                                        class="text-gray-500 hover:text-brand-500 transition-colors"
                                                        title="Edit"
                                                        @click="
                                                            openEditModal(item)
                                                        "
                                                    >
                                                        <v-icon
                                                            name="fa-regular-edit"
                                                            scale="0.9"
                                                        />
                                                    </button>
                                                    <button
                                                        v-if="item.can_delete"
                                                        class="text-gray-500 hover:text-error-500 transition-colors"
                                                        title="Hapus"
                                                        @click="
                                                            confirmDelete(
                                                                item.id,
                                                            )
                                                        "
                                                    >
                                                        <OhVueIcon
                                                            name="hi-solid-x"
                                                            scale="0.8"
                                                        />
                                                    </button>
                                                </template>
                                                <div
                                                    v-else
                                                    class="flex justify-center text-success-500"
                                                    title="Disetujui"
                                                >
                                                    <OhVueIcon
                                                        name="hi-solid-check-circle"
                                                        scale="1.1"
                                                    />
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-if="paginatedBimbingans.length === 0">
                                        <td
                                            colspan="5"
                                            class="px-5 py-10 text-center text-gray-500 dark:text-gray-400 italic text-sm"
                                        >
                                            Belum ada catatan bimbingan.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pagination with Icon Style -->
                    <div
                        class="flex items-center justify-between gap-2 px-6 py-4 border-t border-gray-100 dark:border-gray-800 sm:justify-end"
                    >
                        <button
                            @click="handlePageChange(currentPage - 1)"
                            :disabled="currentPage === 1"
                            class="flex items-center gap-2 rounded-lg border border-gray-300 bg-white p-2 sm:p-2.5 text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <span>
                                <svg
                                    class="fill-current"
                                    width="20"
                                    height="20"
                                    viewBox="0 0 20 20"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        fill-rule="evenodd"
                                        clip-rule="evenodd"
                                        d="M2.58203 9.99868C2.58174 10.1909 2.6549 10.3833 2.80152 10.53L7.79818 15.5301C8.09097 15.8231 8.56584 15.8233 8.85883 15.5305C9.15183 15.2377 9.152 14.7629 8.85921 14.4699L5.13911 10.7472L16.6665 10.7472C17.0807 10.7472 17.4165 10.4114 17.4165 9.99715C17.4165 9.58294 17.0807 9.24715 16.6665 9.24715L5.14456 9.24715L8.85919 5.53016C9.15199 5.23717 9.15184 4.7623 8.85885 4.4695C8.56587 4.1767 8.09099 4.17685 7.79819 4.46984L2.84069 9.43049C2.68224 9.568 2.58203 9.77087 2.58203 9.99715C2.58203 9.99766 2.58203 9.99817 2.58203 9.99868Z"
                                    />
                                </svg>
                            </span>
                        </button>

                        <span
                            class="block text-sm font-medium text-gray-700 dark:text-gray-400 sm:hidden"
                        >
                            Halaman {{ currentPage }} dari {{ totalPages }}
                        </span>

                        <ul class="hidden items-center gap-0.5 sm:flex">
                            <li v-for="item in pageNumbers" :key="item.key">
                                <button
                                    v-if="item.type === 'page'"
                                    @click="handlePageChange(item.value)"
                                    :class="[
                                        'flex h-10 w-10 items-center justify-center rounded-lg text-theme-sm font-medium transition-colors',
                                        currentPage === item.value
                                            ? 'bg-brand-500 text-white hover:bg-brand-600'
                                            : 'text-gray-700 hover:bg-brand-500 hover:text-white dark:text-gray-400 dark:hover:text-white',
                                    ]"
                                >
                                    {{ item.value }}
                                </button>
                                <span
                                    v-else
                                    class="flex items-center justify-center w-10 h-10 text-sm font-medium text-gray-700 dark:text-gray-400"
                                >
                                    ...
                                </span>
                            </li>
                        </ul>

                        <button
                            @click="handlePageChange(currentPage + 1)"
                            :disabled="currentPage === totalPages"
                            class="flex items-center gap-2 rounded-lg border border-gray-300 bg-white p-2 sm:p-2.5 text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <span>
                                <svg
                                    class="fill-current"
                                    width="20"
                                    height="20"
                                    viewBox="0 0 20 20"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        fill-rule="evenodd"
                                        clip-rule="evenodd"
                                        d="M17.4165 9.9986C17.4168 10.1909 17.3437 10.3832 17.197 10.53L12.2004 15.5301C11.9076 15.8231 11.4327 15.8233 11.1397 15.5305C10.8467 15.2377 10.8465 14.7629 11.1393 14.4699L14.8594 10.7472L3.33203 10.7472C2.91782 10.7472 2.58203 10.4114 2.58203 9.99715C2.58203 9.58294 2.91782 9.24715 3.33203 9.24715L14.854 9.24715L11.1393 5.53016C10.8465 5.23717 10.8467 4.7623 11.1397 4.4695C11.4327 4.1767 11.9075 4.17685 12.2003 4.46984L17.1578 9.43049C17.3163 9.568 17.4165 9.77087 17.4165 9.99715C17.4165 9.99763 17.4165 9.99812 17.4165 9.9986Z"
                                    />
                                </svg>
                            </span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Dosen Pembimbing -->
            <div class="xl:col-span-1">
                <div
                    class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]"
                >
                    <div class="flex flex-col items-center">
                        <div class="relative w-28 h-28 mb-4">
                            <div
                                class="w-full h-full overflow-hidden border-2 border-white rounded-full shadow-theme-md dark:border-gray-800"
                            >
                                <img
                                    :src="
                                        dosenPembimbing.photo ||
                                        defaultUserImage
                                    "
                                    alt="Dosen Profile"
                                    class="object-cover w-full h-full"
                                />
                            </div>
                        </div>

                        <span
                            class="mb-2 text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400"
                        >
                            Dosen Pembimbing
                        </span>

                        <h4
                            class="text-center text-lg font-semibold text-gray-800 dark:text-white/90"
                        >
                            {{ dosenPembimbing.nama_dosen }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- FORM MODAL -->
        <Modal
            v-if="isFormModalOpen"
            :fullScreenBackdrop="true"
            @close="isFormModalOpen = false"
        >
            <template #body>
                <div
                    class="relative w-full max-w-[570px] overflow-hidden rounded-3xl bg-white shadow-2xl dark:bg-gray-900"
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
                                    Silakan isi detail bimbingan Anda di bawah
                                    ini.
                                </p>
                            </div>
                            <button
                                @click="isFormModalOpen = false"
                                class="flex size-8 items-center justify-center rounded-full bg-gray-50 text-gray-400 transition-colors hover:bg-gray-100 dark:bg-gray-800 dark:text-gray-500 dark:hover:text-gray-400"
                            >
                                <OhVueIcon name="hi-solid-x" />
                            </button>
                        </div>

                        <form @submit.prevent="save" class="space-y-6">
                            <BimbinganForm :form="form" />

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
                                    <OhVueIcon
                                        v-if="form.processing"
                                        name="hi-solid-refresh"
                                        class="mr-2 animate-spin"
                                    />
                                    {{
                                        isEdit
                                            ? 'Simpan Perubahan'
                                            : 'Tambah Bimbingan'
                                    }}
                                </Button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>
        </Modal>

        <!-- DETAIL MODAL -->
        <Modal
            v-if="isDetailModalOpen"
            :fullScreenBackdrop="true"
            @close="isDetailModalOpen = false"
        >
            <template #body>
                <div
                    class="relative w-full max-w-[500px] overflow-hidden rounded-3xl bg-white shadow-2xl dark:bg-gray-900"
                >
                    <div class="h-2 bg-brand-500"></div>
                    <div class="px-8 pb-10 pt-8">
                        <div class="mb-6 flex items-start justify-between">
                            <div>
                                <h4
                                    class="text-xl font-bold text-gray-800 dark:text-white/90"
                                >
                                    Detail Bimbingan
                                </h4>
                                <p
                                    class="mt-1 text-sm text-gray-500 dark:text-gray-400"
                                >
                                    Sesi bimbingan tanggal:
                                    <strong>{{
                                        selectedBimbingan?.tanggal_bimbingan_formatted
                                    }}</strong>
                                </p>
                            </div>
                            <button
                                @click="isDetailModalOpen = false"
                                class="flex size-8 items-center justify-center rounded-full bg-gray-50 text-gray-400 transition-colors hover:bg-gray-100 dark:bg-gray-800 dark:text-gray-500 dark:hover:text-gray-400"
                            >
                                <OhVueIcon name="hi-solid-x" />
                            </button>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <h5
                                    class="mb-1 text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400"
                                >
                                    Rangkuman
                                </h5>
                                <textarea
                                    rows="6"
                                    class="dark:bg-dark-900 w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-sm text-gray-800 outline-none transition-all dark:border-gray-800 dark:bg-gray-900/50 dark:text-white/90"
                                    readonly
                                    :value="selectedBimbingan?.rangkuman"
                                ></textarea>
                            </div>

                            <div>
                                <h5
                                    class="mb-1 text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400"
                                >
                                    Keterangan
                                </h5>
                                <div
                                    class="rounded-xl border border-gray-100 bg-gray-50/50 p-4 text-sm leading-relaxed text-gray-800 dark:border-gray-800 dark:bg-white/[0.03] dark:text-white/90 whitespace-pre-wrap"
                                >
                                    <template
                                        v-if="selectedBimbingan?.keterangan"
                                    >
                                        {{ selectedBimbingan?.keterangan }}
                                    </template>
                                    <template v-else> - </template>
                                </div>
                            </div>

                            <div
                                class="flex items-center justify-between py-4 border-t border-gray-100 dark:border-gray-800 mt-6"
                            >
                                <span
                                    class="text-sm text-gray-500 dark:text-gray-400 font-medium"
                                    >Status Bimbingan:</span
                                >
                                <Badge
                                    :color="
                                        mapTailAdminColor(
                                            selectedBimbingan?.status_color,
                                        )
                                    "
                                    size="md"
                                >
                                    {{ selectedBimbingan?.status_label }}
                                </Badge>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <Button
                                variant="primary"
                                @click="isDetailModalOpen = false"
                                class="px-8"
                            >
                                Tutup
                            </Button>
                        </div>
                    </div>
                </div>
            </template>
        </Modal>

        <!-- DELETE CONFIRMATION MODAL -->
        <Modal
            v-if="isDeleteModalOpen"
            :fullScreenBackdrop="true"
            @close="isDeleteModalOpen = false"
        >
            <template #body>
                <div
                    class="relative w-full max-w-[500px] rounded-3xl bg-white p-6 shadow-2xl dark:bg-gray-900 lg:p-10"
                >
                    <div class="text-center">
                        <div class="flex justify-center mb-6">
                            <div
                                class="flex items-center justify-center bg-error-50 dark:bg-error-500/15 text-error-600 rounded-full size-20"
                            >
                                <OhVueIcon name="hi-solid-x" scale="2" />
                            </div>
                        </div>
                        <h4
                            class="mb-2 text-2xl font-semibold text-gray-800 dark:text-white/90 sm:text-title-sm"
                        >
                            Hapus Catatan Bimbingan?
                        </h4>
                        <p
                            class="text-sm leading-6 text-gray-500 dark:text-gray-400"
                        >
                            Apakah Anda yakin ingin menghapus catatan bimbingan
                            ini? Tindakan ini tidak dapat dibatalkan.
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
                                class="bg-error-600 hover:bg-error-700 text-white"
                                :disabled="form.processing"
                                @click="destroy"
                            >
                                <OhVueIcon
                                    v-if="form.processing"
                                    name="hi-solid-refresh"
                                    class="mr-2 animate-spin"
                                />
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
import { ref, computed } from 'vue'
import { Head, usePage } from '@inertiajs/vue3'
import { OhVueIcon } from 'oh-vue-icons'

// Components
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageBreadcrumb from '@/Components/Common/PageBreadcrumb.vue'
import Badge from '@/Components/Common/Badge.vue'
import Button from '@/Components/Common/Button.vue'
import Alert from '@/Components/Common/Alert.vue'
import Modal from '@/Components/Common/Modal.vue'
import ProfileCard from '@/Components/ProfileCard.vue'
import BimbinganForm from '@/Components/Domain/Bimbingan/BimbinganForm.vue'

// Composables & Types
import { useBimbinganMahasiswaActions } from '@/Composables/Bimbingan/useBimbinganMahasiswaActions'
import { usePhotoUrl } from '@/Composables/usePhotoUrl'
import { mapTailAdminColor } from '@/Composables/useStatusHelpers'
import defaultUserImage from '@/assets/images/default-user.png'
import type { Bimbingan, User } from '@/types'

const props = defineProps<{
    canAddBimbingan: boolean
    dosen: { nama_dosen: string; photo?: string | null } | null
    bimbingans: Bimbingan[]
    error?: string | null
}>()

const page = usePage()
const currentUser = computed(() => page.props.auth.user as User)

// Modal setup & Actions logic
const {
    form,
    modalTitle,
    isEdit,
    isFormModalOpen,
    isDeleteModalOpen,
    openCreateModal,
    openEditModal,
    save,
    confirmDelete,
    destroy,
} = useBimbinganMahasiswaActions()

// -- Pagination Logic --
const currentPage = ref(1)
const itemsPerPage = 5

const totalPages = computed(
    () => Math.ceil(props.bimbingans.length / itemsPerPage) || 1,
)

const paginatedBimbingans = computed(() => {
    const start = (currentPage.value - 1) * itemsPerPage
    const end = start + itemsPerPage
    return props.bimbingans.slice(start, end)
})

const handlePageChange = (page: number) => {
    if (page < 1 || page > totalPages.value) return
    currentPage.value = page
}

interface PageItem {
    type: 'page' | 'ellipsis'
    value: number
    key: string
}

const pageNumbers = computed((): PageItem[] => {
    const numbers: PageItem[] = []
    const maxVisiblePages = 7

    if (totalPages.value <= maxVisiblePages) {
        for (let i = 1; i <= totalPages.value; i++) {
            numbers.push({ type: 'page', value: i, key: `page-${i}` })
        }
    } else {
        numbers.push({ type: 'page', value: 1, key: 'page-1' })
        if (currentPage.value > 3)
            numbers.push({ type: 'ellipsis', value: 1, key: 'ellipsis-1' })

        let start = Math.max(2, currentPage.value - 1)
        let end = Math.min(totalPages.value - 1, currentPage.value + 1)

        if (currentPage.value <= 3) end = 5
        if (currentPage.value >= totalPages.value - 2)
            start = totalPages.value - 4

        for (let i = start; i <= end; i++) {
            numbers.push({ type: 'page', value: i, key: `page-${i}` })
        }

        if (currentPage.value < totalPages.value - 2)
            numbers.push({
                type: 'ellipsis',
                value: totalPages.value,
                key: 'ellipsis-2',
            })
        numbers.push({
            type: 'page',
            value: totalPages.value,
            key: `page-${totalPages.value}`,
        })
    }

    return numbers
})

// -- Detail Modal Logic --
const isDetailModalOpen = ref(false)
const selectedBimbingan = ref<Bimbingan | null>(null)

const showDetail = (item: Bimbingan) => {
    selectedBimbingan.value = item
    isDetailModalOpen.value = true
}

// -- Photo Resolving --
const currentUserPhotoUrl = computed(() => {
    const photo = currentUser.value?.photo
    if (photo) {
        return photo.startsWith('http') ? photo : `/storage/${photo}`
    }
    return defaultUserImage
})

const dosenPhoto = computed(() => props.dosen?.photo ?? null)
const { photoUrl: dosenPhotoUrl } = usePhotoUrl(dosenPhoto)

const dosenPembimbing = computed(() => ({
    nama_dosen: props.dosen?.nama_dosen ?? 'Belum Ditentukan',
    photo: dosenPhotoUrl.value,
}))
</script>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
    height: 6px;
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

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
