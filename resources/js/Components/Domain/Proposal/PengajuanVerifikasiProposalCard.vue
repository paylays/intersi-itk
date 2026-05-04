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
                        Verifikasi Proposal Kerja Praktik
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
                        message="Silakan ajukan proposal Anda untuk memulai proses verifikasi."
                    />
                </div>

                <div
                    v-else-if="shouldShowModalButton && !isProposalApproved"
                    class="py-4"
                >
                    <!-- This covers cases where it was rejected and needs resubmit, or just viewing -->
                    <Alert
                        v-if="dosenStatus === 'pending'"
                        variant="warning"
                        title="Proses Verifikasi"
                        message="Proposal Anda sedang menunggu persetujuan dari Dosen Pembimbing."
                    />
                </div>

                <div
                    v-if="isProposalApproved"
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
                                    Proposal Disetujui
                                </h4>
                                <p
                                    class="text-xs text-success-600/80 dark:text-success-400"
                                >
                                    Verifikasi lengkap. Anda bisa melanjutkan ke
                                    tahap berikutnya.
                                </p>
                            </div>
                        </div>
                        <a
                            v-if="proposalId"
                            :href="route('pdf.proposal.download', proposalId)"
                            target="_blank"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-success-500 px-5 py-2.5 text-sm font-bold text-white transition-all hover:bg-success-600 hover:shadow-lg hover:shadow-success-500/20 active:scale-95 shadow-theme-xs"
                        >
                            <v-icon name="hi-solid-download" />
                            Unduh Lembar Pengesahan
                        </a>
                    </div>
                </div>

                <div v-if="isProposalApproved">
                    <Alert
                        variant="info"
                        title="Ada rencana ganti mitra KP?"
                        message="Jika Anda perlu mengganti mitra meskipun proposal ini sudah disetujui, Anda wajib mengajukan proposal baru untuk proses tanda tangan ulang."
                    />
                </div>

                <!-- Error / Block Reason -->
                <div v-if="props.uploadProposalBlockReason && !hasSubmitted">
                    <Alert
                        variant="error"
                        title="Akses Dibatasi"
                        :message="props.uploadProposalBlockReason"
                    />
                </div>

                <!-- Main Action Button -->
                <div></div>
                <Button
                    v-if="shouldShowModalButton"
                    @click="isModalOpen = true"
                    :disabled="!canUploadProposal"
                    class="w-full !rounded-xl !py-4 text-base font-bold transition-all hover:shadow-xl hover:shadow-brand-500/20"
                    variant="primary"
                    size="md"
                >
                    <v-icon :name="openModalIcon" class="mr-2" />
                    {{ openModalLabel }}
                </Button>
            </div>
        </div>

        <!-- NEW MODAL UI -->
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
                                    {{ modalTitle }}
                                </h4>
                                <p
                                    class="mt-1 text-sm text-gray-500 dark:text-gray-400"
                                >
                                    Unggah draf proposal Anda dalam format PDF.
                                </p>
                            </div>
                            <button
                                @click="isModalOpen = false"
                                class="flex size-8 items-center justify-center rounded-full bg-gray-50 text-gray-400 transition-colors hover:bg-gray-100 dark:bg-gray-800 dark:text-gray-500 dark:hover:text-gray-400"
                            >
                                <v-icon name="hi-solid-x" />
                            </button>
                        </div>

                        <form
                            @submit.prevent="submitProposal"
                            class="space-y-6"
                        >
                            <div
                                v-if="isProposalApproved"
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
                                        Anda sedang melakukan pergantian mitra.
                                        Proposal lama akan digantikan dengan
                                        yang baru ini.
                                    </p>
                                </div>
                            </div>

                            <!-- Form Fields -->
                            <div class="grid grid-cols-1 gap-5">
                                <div
                                    v-if="isNamaMitraRequired"
                                    class="space-y-2"
                                >
                                    <label
                                        class="text-sm font-bold text-gray-700 dark:text-gray-400"
                                        >Nama Mitra Baru</label
                                    >
                                    <input
                                        type="text"
                                        v-model="formProposal.nama_mitra"
                                        placeholder="Contoh: PT. Teknologi Maju Utama"
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-sm outline-none transition-all focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900/50"
                                    />
                                    <p
                                        v-if="formProposal.errors.nama_mitra"
                                        class="text-xs font-medium text-error-500"
                                    >
                                        {{ formProposal.errors.nama_mitra }}
                                    </p>
                                </div>

                                <div
                                    v-if="isNamaMitraRequired"
                                    class="space-y-2"
                                >
                                    <label
                                        class="text-sm font-bold text-gray-700 dark:text-gray-400"
                                        >Alamat Mitra Baru</label
                                    >
                                    <textarea
                                        v-model="formProposal.alamat_mitra"
                                        rows="3"
                                        placeholder="Alamat lengkap operasional mitra baru..."
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-sm outline-none transition-all focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900/50"
                                    ></textarea>
                                    <p
                                        v-if="formProposal.errors.alamat_mitra"
                                        class="text-xs font-medium text-error-500"
                                    >
                                        {{ formProposal.errors.alamat_mitra }}
                                    </p>
                                </div>

                                <div class="space-y-2">
                                    <label
                                        class="text-sm font-bold text-gray-700 dark:text-gray-400"
                                        >Unggah File Proposal (PDF)</label
                                    >
                                    <div class="relative">
                                        <input
                                            type="file"
                                            @change="
                                                e =>
                                                    (formProposal.file_proposal =
                                                        (
                                                            e.target as HTMLInputElement
                                                        ).files?.[0] || null)
                                            "
                                            accept="application/pdf"
                                            class="block w-full text-sm text-gray-500 file:mr-4 file:rounded-xl file:border-0 file:bg-gray-100 file:px-4 file:py-3 file:text-sm file:font-bold file:text-gray-700 hover:file:bg-gray-200 dark:file:bg-gray-800 dark:file:text-gray-300"
                                        />
                                    </div>
                                    <p
                                        v-if="formProposal.errors.file_proposal"
                                        class="text-xs font-medium text-error-500"
                                    >
                                        {{ formProposal.errors.file_proposal }}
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
                                    :disabled="formProposal.processing"
                                    class="!rounded-xl !px-8 font-bold"
                                >
                                    <v-icon
                                        v-if="formProposal.processing"
                                        name="hi-solid-refresh"
                                        class="mr-2 animate-spin"
                                    />
                                    {{ submitLabel }}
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
    isProposalApproved?: boolean
    proposalStatus?: { dosen: string | null; koorpro: string | null }
    proposalId?: number | null
    proposalHistory?: any[]
    canUploadProposal?: boolean
    uploadProposalBlockReason?: string
}>()

const isModalOpen = ref(false)

const formProposal = useForm({
    file_proposal: null as File | null,
    nama_mitra: '',
    alamat_mitra: '',
})

const dosenStatus = computed(() => {
    const s = props.proposalStatus?.dosen ?? null
    return s === 'rejected' ? 'pending' : s
})

const koorproStatus = computed(() => {
    const s = props.proposalStatus?.koorpro ?? null
    return s === 'rejected' ? 'pending' : s
})

const hasSubmitted = computed(() => !!dosenStatus.value)

// ── Status Stepper Logic ──────────────────────────────────────────────────
type StepStatus = 'pending' | 'current' | 'completed' | 'error'

const steps = computed(() => [
    {
        id: 1,
        name: 'Upload Proposal',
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
        status: props.isProposalApproved
            ? ('completed' as StepStatus)
            : ('pending' as StepStatus),
        icon: 'hi-solid-check-circle',
    },
])

const shouldShowModalButton = computed(
    () => !hasSubmitted.value || props.isProposalApproved,
)

const openModalLabel = computed(() => {
    if (!hasSubmitted.value) return 'Ajukan Proposal'
    if (props.isProposalApproved) return 'Ganti Mitra / Proposal Baru'
    return 'Ajukan Proposal'
})

const openModalIcon = computed(() => {
    if (!hasSubmitted.value) return 'hi-solid-plus'
    return 'hi-solid-refresh'
})

const modalTitle = computed(() => {
    if (props.isProposalApproved) return 'Ajukan Proposal Baru (Ganti Mitra)'
    return 'Ajukan Proposal'
})

const submitLabel = computed(() => {
    return props.isProposalApproved ? 'Kirim Proposal Baru' : 'Kirim Proposal'
})

const isNamaMitraRequired = computed(() => props.isProposalApproved)

const submitProposal = () => {
    if (isNamaMitraRequired.value) {
        if (!formProposal.nama_mitra.trim()) {
            formProposal.errors.nama_mitra = 'Nama mitra baru wajib diisi.'
            return
        }
        if (!formProposal.alamat_mitra.trim()) {
            formProposal.errors.alamat_mitra = 'Alamat mitra baru wajib diisi.'
            return
        }
    }

    formProposal.post(route('proposal.store'), {
        onSuccess: () => {
            formProposal.reset()
            isModalOpen.value = false
        },
    })
}
</script>
