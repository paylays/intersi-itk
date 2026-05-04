<template>
    <div class="space-y-6">
        <!-- MAIN STATUS DASHBOARD -->
        <div
            class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]"
        >
            <!-- Header Section -->
            <div
                class="flex flex-col gap-4 border-b border-gray-100 p-6 dark:border-gray-800 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <h3
                        class="text-lg font-bold text-gray-800 dark:text-white/90"
                    >
                        Verifikasi Laporan Kerja Praktik
                    </h3>
                </div>
            </div>

            <!-- Stepper Section -->
            <div class="px-6 py-8">
                <div class="relative flex flex-col gap-8 md:flex-row">
                    <div
                        v-for="(step, index) in steps"
                        :key="step.id"
                        class="relative flex flex-1 items-start gap-4 md:flex-col md:items-center md:text-center"
                    >
                        <!-- Line Connector -->
                        <div
                            v-if="index !== steps.length - 1"
                            class="absolute left-5 top-10 h-full w-px bg-gray-200 dark:bg-gray-800 md:left-1/2 md:top-5 md:h-px md:w-full md:translate-x-1/2"
                            :class="{
                                'bg-brand-500':
                                    steps[index + 1].status === 'completed' ||
                                    steps[index + 1].status === 'current',
                            }"
                        ></div>

                        <!-- Step Icon -->
                        <div
                            class="relative z-10 flex size-10 items-center justify-center rounded-full transition-all duration-300"
                            :class="[
                                step.status === 'completed'
                                    ? 'bg-brand-500 text-white shadow-lg shadow-brand-500/20'
                                    : step.status === 'current'
                                      ? 'border-2 border-brand-500 bg-white text-brand-500 ring-4 ring-brand-50 shadow-theme-xs dark:bg-gray-900 dark:ring-brand-500/10'
                                      : 'border-2 border-gray-200 bg-gray-50 text-gray-400 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-500',
                            ]"
                        >
                            <v-icon
                                v-if="step.status === 'completed'"
                                name="hi-solid-check-circle"
                                scale="1.2"
                            />
                            <v-icon v-else :name="step.icon" scale="1.1" />
                        </div>

                        <!-- Step Labels -->
                        <div class="flex flex-col gap-1 md:mt-4">
                            <span
                                class="text-sm font-semibold"
                                :class="[
                                    step.status === 'completed' ||
                                    step.status === 'current'
                                        ? 'text-gray-800 dark:text-white/90'
                                        : 'text-gray-400 dark:text-gray-500',
                                ]"
                            >
                                {{ step.name }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content / Message Section -->
            <div class="space-y-4 p-6 pt-0">
                <div v-if="!hasSubmitted" class="py-4">
                    <Alert
                        variant="info"
                        title="Belum ada pengajuan"
                        message="Silakan ajukan laporan Anda untuk memulai proses verifikasi."
                    />
                </div>

                <div v-else-if="!isLaporanApproved" class="py-4">
                    <Alert
                        v-if="dosenStatus === 'pending'"
                        variant="warning"
                        title="Proses Verifikasi"
                        message="Laporan Anda sedang menunggu persetujuan dari Dosen Pembimbing."
                    />
                </div>

                <div
                    v-if="isLaporanApproved"
                    class="rounded-xl bg-success-50/50 p-5 dark:bg-success-500/5"
                >
                    <div
                        class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
                    >
                        <div class="flex items-center gap-3">
                            <div
                                class="flex size-12 items-center justify-center rounded-full bg-success-100 text-success-600 dark:bg-success-500/15"
                            >
                                <v-icon
                                    name="hi-solid-check-circle"
                                    scale="1.5"
                                />
                            </div>
                            <div>
                                <h4
                                    class="font-bold text-success-700 dark:text-success-500"
                                >
                                    Laporan Terverifikasi
                                </h4>
                                <p
                                    class="text-xs text-success-600/80 dark:text-success-400"
                                >
                                    Verifikasi lengkap. Lembar pengesahan siap
                                    diunduh.
                                </p>
                            </div>
                        </div>
                        <a
                            v-if="laporanId"
                            :href="route('pdf.laporan.download', laporanId)"
                            target="_blank"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-success-500 px-5 py-2.5 text-sm font-bold text-white transition-all hover:bg-success-600 hover:shadow-lg hover:shadow-success-500/20 active:scale-95 shadow-theme-xs"
                        >
                            <v-icon name="hi-solid-download" />
                            Unduh Lembar Pengesahan
                        </a>
                    </div>
                </div>

                <!-- Error / Block Reason -->
                <div v-if="props.uploadLaporanBlockReason && !hasSubmitted">
                    <Alert
                        variant="error"
                        title="Akses Dibatasi"
                        :message="props.uploadLaporanBlockReason"
                    />
                </div>

                <!-- Main Action Button -->
                <Button
                    @click="isModalOpen = true"
                    :disabled="!canUploadLaporan || hasSubmitted"
                    class="w-full !rounded-xl !py-4 text-base font-bold transition-all hover:shadow-xl hover:shadow-brand-500/20"
                    variant="primary"
                    size="md"
                >
                    <v-icon name="hi-solid-plus" class="mr-2" />
                    Ajukan Laporan
                </Button>
            </div>
        </div>

        <!-- MODAL UI -->
        <Modal
            v-if="isModalOpen"
            :fullScreenBackdrop="true"
            @close="isModalOpen = false"
        >
            <template #body>
                <div
                    class="relative w-full max-w-[600px] overflow-hidden rounded-3xl bg-white shadow-2xl dark:bg-gray-900"
                >
                    <!-- Modal Header with Brand Accent -->
                    <div class="h-2 bg-brand-500"></div>
                    <div class="px-8 pb-6 pt-8">
                        <div class="mb-6 flex items-start justify-between">
                            <div>
                                <h4
                                    class="text-2xl font-bold text-gray-800 dark:text-white/90"
                                >
                                    Ajukan Laporan
                                </h4>
                                <p
                                    class="mt-1 text-sm text-gray-500 dark:text-gray-400"
                                >
                                    Unggah file laporan Anda dalam format PDF.
                                </p>
                            </div>
                            <button
                                @click="isModalOpen = false"
                                class="flex size-8 items-center justify-center rounded-full bg-gray-50 text-gray-400 transition-colors hover:bg-gray-100 dark:bg-gray-800 dark:text-gray-500 dark:hover:text-gray-400"
                            >
                                <v-icon name="hi-solid-x" />
                            </button>
                        </div>

                        <form @submit.prevent="submitLaporan" class="space-y-6">
                            <div
                                class="rounded-xl bg-brand-50 p-4 dark:bg-brand-500/10"
                            >
                                <div class="flex gap-3">
                                    <v-icon
                                        name="hi-solid-information-circle"
                                        class="text-brand-500"
                                    />
                                    <p
                                        class="text-xs font-medium text-brand-600 dark:text-brand-400"
                                    >
                                        Pastikan file laporan sudah final karena
                                        pengajuan hanya dapat dilakukan 1 kali.
                                    </p>
                                </div>
                            </div>

                            <!-- Form Fields -->
                            <div class="grid grid-cols-1 gap-5">
                                <div class="space-y-2">
                                    <label
                                        class="text-sm font-bold text-gray-700 dark:text-gray-400"
                                        >Unggah File Laporan (PDF)</label
                                    >
                                    <div class="relative">
                                        <input
                                            type="file"
                                            @change="
                                                e =>
                                                    (formLaporan.file_laporan =
                                                        (
                                                            e.target as HTMLInputElement
                                                        ).files?.[0] || null)
                                            "
                                            accept="application/pdf"
                                            class="block w-full text-sm text-gray-500 file:mr-4 file:rounded-xl file:border-0 file:bg-gray-100 file:px-4 file:py-3 file:text-sm file:font-bold file:text-gray-700 hover:file:bg-gray-100 dark:file:bg-gray-800 dark:file:text-gray-300"
                                        />
                                    </div>
                                    <p
                                        v-if="formLaporan.errors.file_laporan"
                                        class="text-xs font-medium text-error-500"
                                    >
                                        {{ formLaporan.errors.file_laporan }}
                                    </p>
                                </div>
                            </div>

                            <!-- Footer Actions -->
                            <div
                                class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800 mt-8"
                            >
                                <Button
                                    variant="outline"
                                    type="button"
                                    @click="isModalOpen = false"
                                    class="!rounded-xl"
                                >
                                    Batal
                                </Button>
                                <Button
                                    variant="primary"
                                    type="submit"
                                    :disabled="formLaporan.processing"
                                    class="!rounded-xl !px-8 font-bold"
                                >
                                    <v-icon
                                        v-if="formLaporan.processing"
                                        name="hi-solid-refresh"
                                        class="mr-2 animate-spin"
                                    />
                                    Kirim Laporan
                                </Button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>
        </Modal>
    </div>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'
import { useForm } from '@inertiajs/vue3'
import Alert from '@/Components/Common/Alert.vue'
import Modal from '@/Components/Common/Modal.vue'
import Button from '@/Components/Common/Button.vue'

const props = defineProps<{
    isLaporanApproved: boolean
    laporanStatus: { dosen: string | null; koorpro: string | null }
    laporanId: number | null
    laporanHistory: any[]
    canUploadLaporan: boolean
    uploadLaporanBlockReason: string
}>()

const isModalOpen = ref(false)

const formLaporan = useForm({
    file_laporan: null as File | null,
})

// Normalisasi status
const dosenStatus = computed(() => {
    const s = props.laporanStatus?.dosen ?? null
    return s === 'rejected' ? 'pending' : s
})

const koorproStatus = computed(() => {
    const s = props.laporanStatus?.koorpro ?? null
    return s === 'rejected' ? 'pending' : s
})

const hasSubmitted = computed(() => !!props.laporanId)

// ── Status Stepper Logic ──────────────────────────────────────────────────
type StepStatus = 'pending' | 'current' | 'completed' | 'error'

const steps = computed(() => [
    {
        id: 1,
        name: 'Upload Laporan',
        status: hasSubmitted.value
            ? ('completed' as StepStatus)
            : ('current' as StepStatus),
        icon: 'hi-solid-upload',
    },
    {
        id: 2,
        name: 'Verifikasi Dosen',
        status:
            dosenStatus.value === 'approved'
                ? ('completed' as StepStatus)
                : hasSubmitted.value
                  ? ('current' as StepStatus)
                  : ('pending' as StepStatus),
        icon: 'hi-solid-user-group',
    },
    {
        id: 3,
        name: 'Verifikasi Koorpro',
        status:
            koorproStatus.value === 'approved'
                ? ('completed' as StepStatus)
                : dosenStatus.value === 'approved'
                  ? ('current' as StepStatus)
                  : ('pending' as StepStatus),
        icon: 'hi-solid-cog',
    },
    {
        id: 4,
        name: 'Selesai',
        status: props.isLaporanApproved
            ? ('completed' as StepStatus)
            : ('pending' as StepStatus),
        icon: 'hi-solid-check-circle',
    },
])

const submitLaporan = () => {
    formLaporan.post(route('laporan.store'), {
        onSuccess: () => {
            formLaporan.reset()
            isModalOpen.value = false
        },
    })
}
</script>
