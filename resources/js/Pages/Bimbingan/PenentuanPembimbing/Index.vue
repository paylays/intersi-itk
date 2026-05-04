<template>
    <Head title="Penentuan Dosen Pembimbing" />

    <AuthenticatedLayout title="Penentuan Dosen Pembimbing">
        <PageBreadcrumb pageTitle="Penentuan Dosen Pembimbing" />

        <div class="flex flex-col gap-3 mb-6">
            <Alert
                v-if="isActivePeriode"
                variant="info"
                title="Panduan Penentuan Pembimbing"
                message="Geser kartu mahasiswa dari kolom 'Belum Dibimbing' ke kolom dosen yang tersedia. Perubahan akan disimpan sebagai draft terlebih dahulu sebelum Anda memutuskan untuk mem-publish nya."
            />
            <Alert
                v-else
                variant="error"
                title="Mode Lihat Riwayat (Read-Only)"
                message="Anda sedang melihat data periode yang tidak aktif. Fitur drag & drop dinonaktifkan."
            />
        </div>

        <div class="space-y-4">
            <!-- HEADER / STATS ROW -->
            <div
                class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] p-4 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-sm"
            >
                <div class="flex flex-wrap gap-2">
                    <Badge
                        color="info"
                        variant="light"
                        size="md"
                        class="flex items-center gap-1.5 px-3 py-1.5 shadow-sm"
                    >
                        <v-icon name="hi-solid-users" scale="0.9" />
                        {{ totalMahasiswa }} Total
                    </Badge>
                    <Badge
                        color="success"
                        variant="light"
                        size="md"
                        class="flex items-center gap-1.5 px-3 py-1.5 shadow-sm"
                    >
                        <v-icon name="hi-solid-check-circle" scale="0.9" />
                        {{ totalMahasiswa - unassignedList.length }} Assign
                    </Badge>
                    <Badge
                        color="primary"
                        variant="light"
                        size="md"
                        class="flex items-center gap-1.5 px-3 py-1.5 shadow-sm"
                    >
                        <v-icon
                            name="hi-solid-paper-airplane"
                            scale="0.9"
                            class="rotate-90"
                        />
                        {{ publishedCount }} Published
                    </Badge>
                    <Badge
                        v-if="draftCount > 0"
                        color="warning"
                        variant="light"
                        size="md"
                        class="flex items-center gap-1.5 px-3 py-1.5 shadow-sm"
                    >
                        <v-icon name="hi-solid-clock" scale="0.9" />
                        {{ draftCount }} Draft
                    </Badge>
                </div>

                <!-- ACTION BUTTONS -->
                <div class="flex flex-wrap gap-2 items-center">
                    <span
                        v-if="hasPendingChanges"
                        class="text-sm text-warning-500 font-medium flex items-center gap-1 mr-2"
                    >
                        <v-icon
                            name="hi-solid-exclamation-triangle"
                            scale="0.9"
                        />
                        {{ pendingChanges.size }} perubahan belum disimpan
                    </span>
                    <span
                        v-else
                        class="text-sm text-gray-400 font-medium flex items-center gap-1 mr-2"
                    >
                        <v-icon name="hi-solid-check-circle" scale="0.9" />
                        Tidak ada perubahan
                    </span>

                    <Button
                        v-if="hasPendingChanges"
                        variant="outline"
                        size="sm"
                        @click="cancelChanges"
                        class="!px-3 bg-white dark:bg-gray-800"
                    >
                        <v-icon name="hi-solid-x" scale="0.9" class="mr-1" />
                        Batal
                    </Button>

                    <Button
                        size="sm"
                        @click="saveDraft"
                        :disabled="!hasPendingChanges"
                        class="!px-3 !bg-warning-500 hover:!bg-warning-600 border-none text-white shadow-sm disabled:opacity-50"
                    >
                        <v-icon name="hi-solid-save" scale="0.9" class="mr-1" />
                        Simpan Draft
                        <span
                            v-if="hasPendingChanges"
                            class="ml-1 bg-white/20 px-1.5 rounded-md text-xs"
                            >{{ pendingChanges.size }}</span
                        >
                    </Button>

                    <Button
                        size="sm"
                        @click="publishAssignments"
                        :disabled="draftCount === 0"
                        class="!px-3 !bg-success-500 hover:!bg-success-600 border-none text-white shadow-sm disabled:opacity-50"
                    >
                        <v-icon
                            name="hi-solid-paper-airplane"
                            scale="0.9"
                            class="mr-1 rotate-90"
                        />
                        Publish
                        <span
                            v-if="draftCount > 0"
                            class="ml-1 bg-white/20 px-1.5 rounded-md text-xs"
                            >{{ draftCount }}</span
                        >
                    </Button>
                </div>
            </div>

            <!-- DROPDOWN PERIODE -->
            <div class="flex items-center justify-center gap-3">
                <span
                    class="text-sm font-medium text-gray-500 dark:text-gray-400"
                    >Pilih Periode:</span
                >
                <DefaultDropdown
                    :label="selectedPeriodeLabel"
                    :items="dropdownPeriodeItems"
                    @select="item => switchPeriode(item.id)"
                >
                    <template #label>
                        <div class="flex items-center gap-1.5">
                            <v-icon
                                v-if="isActivePeriode"
                                name="bi-dot"
                                scale="2"
                                class="text-success-500 -ml-2 -mr-2"
                            />
                            <span>{{ selectedPeriodeLabel }}</span>
                        </div>
                    </template>
                    <template #item="{ item }: { item: any }">
                        <div class="flex items-center justify-between w-full">
                            <span>{{ item.label }}</span>
                            <v-icon
                                v-if="item.is_active"
                                name="bi-dot"
                                scale="2"
                                class="text-success-500"
                            />
                        </div>
                    </template>
                </DefaultDropdown>
            </div>

            <!-- DRAG & DROP AREA -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
                <!-- KOLOM KIRI: UNASSIGNED -->
                <div
                    class="lg:col-span-1 border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 rounded-2xl flex flex-col h-[calc(100vh-16rem)] min-h-[500px] shadow-sm overflow-hidden"
                >
                    <div
                        class="p-4 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center bg-gray-50/50 dark:bg-gray-800/30"
                    >
                        <h5
                            class="font-semibold text-gray-800 dark:text-gray-200 flex items-center gap-2"
                        >
                            <v-icon
                                name="hi-solid-users"
                                class="text-warning-500"
                            />
                            Belum Dibimbing
                        </h5>
                        <Badge
                            color="warning"
                            variant="solid"
                            class="shadow-sm"
                            >{{ unassignedList.length }}</Badge
                        >
                    </div>
                    <div
                        class="p-4 overflow-y-auto flex-1 custom-scrollbar bg-gray-50/30 dark:bg-gray-900/50"
                    >
                        <draggable
                            class="space-y-3 min-h-[100px]"
                            :list="unassignedList"
                            :group="isActivePeriode ? 'people' : 'disabled'"
                            :disabled="!isActivePeriode"
                            :move="() => isActivePeriode"
                            @change="e => onChange(e, null)"
                            @start="dragging = true"
                            @end="dragging = false"
                        >
                            <div
                                v-for="student in unassignedList"
                                :key="student.id"
                                class="p-3 bg-white dark:bg-gray-800 rounded-xl border border-warning-200 dark:border-warning-500/30 shadow-sm flex items-center gap-3 transition-all hover:shadow-md cursor-move hover:border-warning-300 dark:hover:border-warning-500/50"
                                :class="{
                                    'opacity-70 cursor-not-allowed':
                                        !isActivePeriode,
                                }"
                            >
                                <div class="flex-shrink-0">
                                    <Avatar
                                        :src="getPhotoUrl(student.photo)"
                                        size="small"
                                        alt="Student Photo"
                                    />
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h6
                                        class="text-xs font-semibold text-gray-800 dark:text-gray-100 truncate"
                                    >
                                        {{ truncateText(student.name, 40) }}
                                    </h6>
                                    <p
                                        class="text-xs text-gray-500 dark:text-gray-400 mt-0.5"
                                    >
                                        Belum ada pembimbing
                                    </p>
                                </div>
                                <v-icon
                                    name="hi-solid-menu"
                                    class="text-gray-300 dark:text-gray-600 flex-shrink-0"
                                    scale="0.8"
                                />
                            </div>

                            <div
                                v-if="unassignedList.length === 0"
                                class="py-16 flex flex-col items-center justify-center text-center"
                            >
                                <div
                                    class="w-16 h-16 bg-success-50 dark:bg-success-500/10 rounded-full flex items-center justify-center mb-4"
                                >
                                    <v-icon
                                        name="hi-solid-check"
                                        class="text-success-500"
                                        scale="1.8"
                                    />
                                </div>
                                <h6
                                    class="text-gray-700 dark:text-gray-300 font-medium mb-1"
                                >
                                    Semua Ter-assign!
                                </h6>
                                <p class="text-xs text-gray-400">
                                    Seluruh mahasiswa telah <br />
                                    mendapatkan dosen pembimbing.
                                </p>
                            </div>
                        </draggable>
                    </div>
                </div>

                <!-- KOLOM KANAN: DOSEN -->
                <div
                    class="lg:col-span-2 border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 rounded-2xl flex flex-col h-[calc(100vh-16rem)] min-h-[500px] shadow-sm overflow-hidden"
                >
                    <div
                        class="p-4 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center bg-gray-50/50 dark:bg-gray-800/30"
                    >
                        <h5
                            class="font-semibold text-gray-800 dark:text-gray-200 flex items-center gap-2"
                        >
                            <v-icon name="fa-user-tie" class="text-brand-500" />
                            Daftar Dosen Pembimbing
                        </h5>
                        <Badge color="primary" variant="solid" class="shadow-sm"
                            >{{ dosenList.length }} Dosen</Badge
                        >
                    </div>

                    <div
                        class="p-4 overflow-y-auto flex-1 custom-scrollbar bg-gray-50/30 dark:bg-gray-900/50"
                    >
                        <div
                            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-4"
                        >
                            <div
                                v-for="dosen in dosenList"
                                :key="dosen.id"
                                class="bg-gray-50 dark:bg-gray-800/40 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden hover:border-brand-300 dark:hover:border-brand-500/50 transition-colors flex flex-col min-h-[220px]"
                            >
                                <div
                                    class="px-3 py-3 border-b border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 flex justify-between items-center cursor-move"
                                >
                                    <div
                                        class="flex items-center gap-2.5 overflow-hidden flex-1 mr-2"
                                    >
                                        <div class="shrink-0">
                                            <Avatar
                                                :src="getPhotoUrl(dosen.photo)"
                                                size="small"
                                                alt="Dosen Photo"
                                            />
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <h6
                                                class="text-xs font-semibold text-gray-800 dark:text-gray-100 truncate"
                                                :title="dosen.name"
                                            >
                                                {{ truncateText(dosen.name) }}
                                            </h6>
                                        </div>
                                    </div>
                                    <Badge
                                        color="primary"
                                        variant="light"
                                        size="sm"
                                        class="shrink-0 font-medium whitespace-nowrap"
                                    >
                                        {{ dosen.tasks.length }} Mhs
                                    </Badge>
                                </div>

                                <div class="p-3 flex-1 relative flex flex-col">
                                    <draggable
                                        class="flex-1 space-y-2.5 relative z-10"
                                        :list="dosen.tasks"
                                        :group="
                                            isActivePeriode
                                                ? 'people'
                                                : 'disabled'
                                        "
                                        :disabled="!isActivePeriode"
                                        :move="() => isActivePeriode"
                                        @change="e => onChange(e, dosen.id)"
                                        @start="dragging = true"
                                        @end="dragging = false"
                                        style="min-height: 120px"
                                    >
                                        <div
                                            v-for="mhs in dosen.tasks"
                                            :key="mhs.id"
                                            class="px-3 py-2 rounded-lg border shadow-sm flex items-center justify-between gap-2 bg-white dark:bg-gray-800 transition-transform hover:-translate-y-0.5 cursor-move"
                                            :class="[
                                                !isActivePeriode
                                                    ? 'opacity-80 cursor-not-allowed'
                                                    : '',
                                                mhs.assignment_status ===
                                                'draft'
                                                    ? 'border-warning-300 dark:border-warning-500/40 hover:border-warning-400'
                                                    : 'border-success-300 dark:border-success-500/40 hover:border-success-400',
                                            ]"
                                        >
                                            <div
                                                class="flex items-center gap-2 overflow-hidden flex-1 py-0.5"
                                            >
                                                <v-icon
                                                    name="hi-solid-check-circle"
                                                    scale="0.8"
                                                    :class="
                                                        mhs.assignment_status ===
                                                        'draft'
                                                            ? 'text-warning-500'
                                                            : 'text-success-500'
                                                    "
                                                    class="shrink-0"
                                                />
                                                <span
                                                    class="text-xs font-medium text-gray-700 dark:text-gray-200 truncate"
                                                    :title="mhs.name"
                                                >
                                                    {{
                                                        truncateText(
                                                            mhs.name,
                                                            40,
                                                        )
                                                    }}
                                                </span>
                                            </div>
                                            <Badge
                                                v-if="
                                                    mhs.assignment_status ===
                                                    'draft'
                                                "
                                                color="warning"
                                                variant="light"
                                                size="sm"
                                                class="shrink-0 py-0 text-[10px]"
                                                >Draft</Badge
                                            >
                                        </div>
                                    </draggable>

                                    <!-- Empty Drop Zone Placeholder -->
                                    <div
                                        v-if="dosen.tasks.length === 0"
                                        class="absolute inset-0 m-3 border-2 border-dashed border-gray-300 dark:border-gray-700 rounded-xl flex flex-col items-center justify-center text-gray-400 dark:text-gray-500 z-0 bg-gray-50/50 dark:bg-gray-800/30"
                                    >
                                        <v-icon
                                            name="hi-solid-arrow-down-tray"
                                            scale="1.2"
                                            class="mb-2"
                                        />
                                        <span class="text-xs font-medium"
                                            >Drop kartu di sini</span
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL: Ganti Periode -->
        <Modal
            v-if="isSwitchPeriodeModalOpen"
            @close="isSwitchPeriodeModalOpen = false"
            :fullScreenBackdrop="true"
        >
            <template #body>
                <div
                    class="relative w-full max-w-md bg-white rounded-3xl dark:bg-gray-900 overflow-hidden shadow-2xl m-4 p-8"
                >
                    <div class="text-center">
                        <div class="flex justify-center mb-6">
                            <div
                                class="flex items-center justify-center bg-warning-50 dark:bg-warning-500/15 text-warning-500 rounded-full w-20 h-20"
                            >
                                <v-icon
                                    name="hi-solid-exclamation-triangle"
                                    scale="2.5"
                                />
                            </div>
                        </div>
                        <h4
                            class="mb-2 text-xl font-bold text-gray-800 dark:text-white/90"
                        >
                            Pindah Periode?
                        </h4>
                        <p
                            class="text-sm leading-6 text-gray-500 dark:text-gray-400 mb-6"
                        >
                            Anda memiliki
                            <strong>perubahan yang belum disimpan</strong>. Jika
                            Anda pindah periode sekarang, semua draft perubahan
                            akan hilang.
                        </p>
                        <div
                            class="flex items-center justify-center w-full gap-3"
                        >
                            <Button
                                variant="outline"
                                @click="isSwitchPeriodeModalOpen = false"
                                >Batal</Button
                            >
                            <Button
                                class="!bg-warning-500 hover:!bg-warning-600 text-white border-none"
                                @click="confirmSwitchPeriode"
                            >
                                Tetap Pindah
                            </Button>
                        </div>
                    </div>
                </div>
            </template>
        </Modal>

        <!-- MODAL: Batalkan Perubahan -->
        <Modal
            v-if="isCancelChangesModalOpen"
            @close="isCancelChangesModalOpen = false"
            :fullScreenBackdrop="true"
        >
            <template #body>
                <div
                    class="relative w-full max-w-md bg-white rounded-3xl dark:bg-gray-900 overflow-hidden shadow-2xl m-4 p-8"
                >
                    <div class="text-center">
                        <div class="flex justify-center mb-6">
                            <div
                                class="flex items-center justify-center bg-error-50 dark:bg-error-500/15 text-error-500 rounded-full w-20 h-20"
                            >
                                <v-icon
                                    name="bi-arrow-left-right"
                                    scale="2.5"
                                />
                            </div>
                        </div>
                        <h4
                            class="mb-2 text-xl font-bold text-gray-800 dark:text-white/90"
                        >
                            Batalkan Perubahan?
                        </h4>
                        <p
                            class="text-sm leading-6 text-gray-500 dark:text-gray-400 mb-6"
                        >
                            Semua draft yang belum disimpan akan dikembalikan ke
                            state awal. Anda yakin ingin membatalkan perubahan?
                        </p>
                        <div
                            class="flex items-center justify-center w-full gap-3"
                        >
                            <Button
                                variant="outline"
                                @click="isCancelChangesModalOpen = false"
                                >Tutup</Button
                            >
                            <Button
                                class="!bg-error-500 hover:!bg-error-600 text-white border-none"
                                @click="
                                    () => {
                                        executeCancelChanges()
                                        isCancelChangesModalOpen = false
                                    }
                                "
                            >
                                Ya, Batalkan
                            </Button>
                        </div>
                    </div>
                </div>
            </template>
        </Modal>

        <!-- MODAL: Publish -->
        <Modal
            v-if="isPublishModalOpen"
            @close="isPublishModalOpen = false"
            :fullScreenBackdrop="true"
        >
            <template #body>
                <div
                    class="relative w-full max-w-md bg-white rounded-3xl dark:bg-gray-900 overflow-hidden shadow-2xl m-4 p-8"
                >
                    <div class="text-center">
                        <div class="flex justify-center mb-6">
                            <div
                                class="flex items-center justify-center bg-success-50 dark:bg-success-500/15 text-success-500 rounded-full w-20 h-20"
                            >
                                <v-icon
                                    name="hi-solid-paper-airplane"
                                    scale="2.5"
                                    class="rotate-90 ml-1"
                                />
                            </div>
                        </div>
                        <h4
                            class="mb-2 text-xl font-bold text-gray-800 dark:text-white/90"
                        >
                            Publish {{ draftCount }} Assignment?
                        </h4>
                        <p
                            class="text-sm leading-6 text-gray-500 dark:text-gray-400 mb-6"
                        >
                            Anda akan menyimpan dan mempublikasikan data
                            pemetaan dosen pembimbing ini. Mahasiswa dan Dosen
                            terkait akan menerima notifikasi.
                        </p>
                        <div
                            class="flex items-center justify-center w-full gap-3"
                        >
                            <Button
                                variant="outline"
                                @click="isPublishModalOpen = false"
                                >Batal</Button
                            >
                            <Button
                                class="!bg-success-500 hover:!bg-success-600 text-white border-none"
                                @click="
                                    () => {
                                        executePublishAssignments()
                                        isPublishModalOpen = false
                                    }
                                "
                            >
                                Ya, Publish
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
import { Head } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageBreadcrumb from '@/Components/Common/PageBreadcrumb.vue'
import Badge from '@/Components/Common/Badge.vue'
import Button from '@/Components/Common/Button.vue'
import Alert from '@/Components/Common/Alert.vue'
import Modal from '@/Components/Common/Modal.vue'
import Avatar from '@/Components/Common/Avatar.vue'
import DefaultDropdown from '@/Components/Common/DefaultDropdown.vue'
import { VueDraggableNext as draggable } from 'vue-draggable-next'
import { usePhotoUrl } from '@/Composables/usePhotoUrl'

import type { Periode } from '@/types'
import {
    usePenentuanPembimbingActions,
    DraggableTask,
    DraggableDosen,
} from '@/Composables/Bimbingan/usePenentuanPembimbingActions'

interface PeriodeOption {
    id: number
    label: string
    is_active: boolean
}

const props = defineProps<{
    dosens: DraggableDosen[]
    unassignedStudents: DraggableTask[]
    selectedPeriode: Periode
    allPeriodes: PeriodeOption[]
    isActivePeriode: boolean
}>()

const dropdownPeriodeItems = computed(() =>
    props.allPeriodes.map(p => ({
        ...p,
        label: p.label,
    })),
)

const selectedPeriodeLabel = computed(() => {
    return (
        props.allPeriodes.find(p => p.id === props.selectedPeriode.id)?.label ||
        'Pilih Periode'
    )
})

// Modal states
const isSwitchPeriodeModalOpen = ref(false)
const targetPeriodeId = ref<number | null>(null)
const isCancelChangesModalOpen = ref(false)
const isPublishModalOpen = ref(false)

const openSwitchPeriodeModal = (periodeId: number) => {
    targetPeriodeId.value = periodeId
    isSwitchPeriodeModalOpen.value = true
}

const openCancelChangesModal = () => {
    isCancelChangesModalOpen.value = true
}

const openPublishModal = () => {
    isPublishModalOpen.value = true
}

// Action initialization
const {
    unassignedList,
    dosenList,
    dragging,
    pendingChanges,
    hasPendingChanges,
    draftCount,
    totalMahasiswa,
    publishedCount,
    onChange,
    switchPeriode,
    executeSwitchPeriode,
    saveDraft,
    cancelChanges,
    executeCancelChanges,
    publishAssignments,
    executePublishAssignments,
} = usePenentuanPembimbingActions(props, {
    openSwitchPeriodeModal,
    openCancelChangesModal,
    openPublishModal,
})
const { defaultUserImage } = usePhotoUrl(null)

const getPhotoUrl = (photo: string | null | undefined) => {
    if (!photo) return defaultUserImage
    return photo.startsWith('http') ? photo : `/storage/${photo}`
}

const TEXT_TRUNCATE_MAX_LENGTH = 28
const truncateText = (
    text: string | null | undefined,
    maxLength = TEXT_TRUNCATE_MAX_LENGTH,
) => {
    const normalized = (text || '').trim()
    if (!normalized) return '-'
    if (normalized.length <= maxLength) return normalized
    return `${normalized.slice(0, maxLength)}...`
}

const confirmSwitchPeriode = () => {
    if (targetPeriodeId.value !== null) {
        executeSwitchPeriode(targetPeriodeId.value)
    }
}
</script>

<style scoped>
/* Scrollbar Customization for Draggable Lists */
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: rgba(156, 163, 175, 0.5);
    border-radius: 20px;
}
.dark .custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: rgba(75, 85, 99, 0.5);
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background-color: rgba(107, 114, 128, 0.8);
}
</style>
