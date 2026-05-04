<template>
    <Head title="Surat Permohonan KP" />

    <AuthenticatedLayout>
        <PageBreadcrumb pageTitle="Surat Permohonan KP" />

        <div class="space-y-6">
            <Alert
                variant="info"
                title="Panduan Alur Pengajuan Proposal & Surat Permohonan KP"
            >
                <div class="text-sm space-y-2">
                    <p class="font-medium">
                        Mohon perhatikan urutan langkah pengajuan berikut:
                    </p>
                    <ul class="list-decimal list-inside space-y-1 ml-1">
                        <li>
                            <span class="font-semibold text-warning-700"
                                >Assign Dosen:</span
                            >
                            Pastikan Anda sudah mendapatkan Dosen Pembimbing
                            yang ditentukan oleh Koorpro.
                        </li>
                        <li>
                            <span class="font-semibold text-warning-700"
                                >Proposal KP:</span
                            >
                            Ajukan Proposal KP dan pastikan status sudah
                            <span class="italic">Approved</span> oleh Dosen
                            Pembimbing & Koorpro.
                        </li>
                        <li>
                            <span class="font-semibold text-warning-700"
                                >Surat Permohonan:</span
                            >
                            Setelah proposal disetujui, ajukan Surat Permohonan
                            melalui form ini untuk diverifikasi oleh Tendik.
                        </li>
                        <li>
                            <span class="font-semibold text-warning-700"
                                >Surat Pengantar:</span
                            >
                            Jika sudah disetujui Tendik & ada kesepakatan fisik
                            dengan mitra, Anda dapat mengajukan Surat Pengantar
                            KP.
                        </li>
                        <li>
                            <span class="font-semibold text-warning-700"
                                >Perubahan Mitra:</span
                            >
                            Jika Mitra menolak kerja praktik setelah surat
                            diajukan, Anda dapat mengajukan
                            <span class="font-bold underline"
                                >Proposal ulang</span
                            >
                            dengan data mitra yang baru.
                        </li>
                    </ul>
                </div>
            </Alert>

            <!-- ROW 1: CONTENT -->
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
                <!-- LEFT COLUMN: Form Pengajuan Surat Permohonan KP-->
                <div class="xl:col-span-2 space-y-6">
                    <ComponentCard title="Form Pengajuan Surat Permohonan KP">
                        <SuratPermohonanKpForm
                            :form="form"
                            :status="lastSurat?.status"
                            :is-form-disabled="isFormDisabled"
                            :submit-button-text="submitButtonText"
                            :show-submit-button="true"
                            :is-submit-disabled="isSubmitDisabled"
                            :is-lembar-available="props.isLembarAvailable"
                            :nama-mitra="resolvedNamaMitra"
                            :alamat-mitra="resolvedAlamatMitra"
                            :file-view-url="fileViewUrl"
                            :surat-id="lastSurat?.id"
                            :screenshot-persetujuan-mitra-available="
                                !!lastSurat?.screenshot_persetujuan_mitra_path
                            "
                            @submit="submitSurat"
                        />
                    </ComponentCard>
                </div>
                <!-- RIGHT COLUMN: Verifikasi Proposal -->
                <div class="xl:col-span-1">
                    <ComponentCard title="Verifikasi Proposal KP">
                        <div
                            class="flex flex-col items-center justify-center p-2 text-center"
                        >
                            <div class="mb-4">
                                <v-icon
                                    :name="proposalSummary.vueIcon"
                                    scale="3"
                                    :class="proposalSummary.textTailwindClass"
                                />
                            </div>
                            <h4
                                :class="[
                                    'text-lg font-semibold mb-1',
                                    proposalSummary.textTailwindClass,
                                ]"
                            >
                                {{ proposalSummary.title }}
                            </h4>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ proposalSummary.subtitle }}
                            </p>
                            <p
                                v-if="
                                    props.canUploadProposal === false &&
                                    props.uploadProposalBlockReason
                                "
                                class="mt-3 text-xs text-error-500 bg-error-50 dark:bg-error-500/10 p-2 rounded-md"
                            >
                                {{ props.uploadProposalBlockReason }}
                            </p>
                            <div
                                class="flex items-center gap-1.5 relative mt-5"
                            >
                                <v-icon
                                    name="hi-solid-eye"
                                    scale="0.9"
                                    class="text-brand-500"
                                />
                                <Link
                                    :href="route('proposal.index')"
                                    class="block text-sm font-medium text-brand-500 hover:text-brand-600 hover:underline dark:text-brand-400"
                                >
                                    Lihat Detail
                                </Link>
                            </div>
                        </div>
                    </ComponentCard>
                </div>

                <!-- LEFT COLUMN: Form Pengajuan Surat Pengantar KP-->
                <div class="xl:col-span-2 space-y-6">
                    <ComponentCard title="Form Pengajuan Surat Pengantar KP">
                        <div
                            class="p-6 md:p-8 flex flex-col md:flex-row items-center gap-6 text-center md:text-left"
                        >
                            <div class="flex-shrink-0">
                                <!-- State: sudah diajukan -->
                                <v-icon
                                    v-if="isPengantarRequested"
                                    name="la-check-circle-solid"
                                    scale="3"
                                    class="text-success-500"
                                />

                                <!-- State: belum diajukan -->
                                <v-icon
                                    v-else
                                    :name="
                                        canRequestPengantar
                                            ? 'hi-solid-cube'
                                            : 'hi-solid-cube'
                                    "
                                    scale="3"
                                    :class="
                                        canRequestPengantar
                                            ? 'text-brand-500'
                                            : 'text-gray-500 dark:text-gray-400'
                                    "
                                />
                            </div>

                            <div class="flex-grow">
                                <template v-if="isPengantarRequested">
                                    <h4
                                        class="text-lg font-semibold text-success-500 mb-2"
                                    >
                                        Pengajuan Berhasil
                                    </h4>
                                    <p
                                        class="text-gray-600 dark:text-gray-400 text-sm"
                                    >
                                        Silakan tunggu
                                        <span
                                            class="font-semibold text-gray-800 dark:text-white/90"
                                            >2-3 hari kerja</span
                                        >, kemudian Anda dapat mengambil surat
                                        fisik di
                                        <span
                                            class="font-semibold text-gray-800 dark:text-white/90"
                                            >Ruang FSTI B110</span
                                        >.
                                    </p>
                                </template>

                                <template v-else>
                                    <h4
                                        :class="[
                                            'text-lg font-semibold mb-2',
                                            canRequestPengantar
                                                ? 'text-brand-500'
                                                : 'text-gray-500 dark:text-gray-400',
                                        ]"
                                    >
                                        Ajukan Surat Pengantar
                                    </h4>
                                    <p
                                        class="text-gray-600 dark:text-gray-400 mb-4 md:mb-0 text-sm"
                                    >
                                        Jika Proposal dan Surat Permohonan KP
                                        Anda sudah disetujui Mitra KP, Anda
                                        wajib mengajukan Surat Pengantar KP ke
                                        pihak Fakultas.
                                    </p>
                                </template>
                            </div>

                            <div
                                class="flex-shrink-0 w-full md:w-auto"
                                v-if="!isPengantarRequested"
                            >
                                <button
                                    @click="requestSuratPengantarKp"
                                    class="flex items-center justify-center gap-2 w-full md:w-auto px-3 py-3 text-sm font-medium text-white transition-colors rounded-lg bg-brand-500 hover:bg-brand-600 disabled:opacity-60 disabled:cursor-not-allowed shadow-theme-xs"
                                    :disabled="
                                        !canRequestPengantar ||
                                        requestSuratPengantarKpForm.processing
                                    "
                                >
                                    <svg
                                        v-if="
                                            requestSuratPengantarKpForm.processing
                                        "
                                        class="w-4 h-4 animate-spin text-white"
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                    >
                                        <circle
                                            class="opacity-25"
                                            cx="12"
                                            cy="12"
                                            r="10"
                                            stroke="currentColor"
                                            stroke-width="4"
                                        ></circle>
                                        <path
                                            class="opacity-75"
                                            fill="currentColor"
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                        ></path>
                                    </svg>
                                    <v-icon
                                        v-else
                                        name="fa-regular-edit"
                                        scale="0.9"
                                    />
                                    Ajukan Surat Pengantar
                                </button>
                            </div>
                        </div>
                    </ComponentCard>
                </div>
            </div>

            <!-- === ROW 3: Log Activity === -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <!-- Riwayat Surat Permohonan KP -->
                <ActivityCard
                    :activities="props.kpActivity ?? []"
                    mode="surat-permohonan-kp, surat-pengantar-kp"
                    :fileViewUrl="fileViewUrl"
                >
                    <template #subtitle> (UTC+8) </template>
                </ActivityCard>

                <!-- Riwayat Verifikasi Proposal -->
                <ActivityCard
                    :activities="props.kpActivity ?? []"
                    mode="verifikasi-proposal"
                    :fileViewUrl="fileViewUrl"
                >
                    <template #subtitle> (UTC+8) </template>
                </ActivityCard>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import { computed } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import SuratPermohonanKpForm from '@/Components/Domain/Pendaftaran/SuratPermohonanKpForm.vue'
import Alert from '@/Components/Common/Alert.vue'

import {
    useSuratPermohonanKpActions,
    type SuratPermohonanPageProps,
} from '@/Composables/Pendaftaran/useSuratPermohonanKpActions'
import type { KpActivity } from '@/types'
import ActivityCard from '@/Components/ActivityCard.vue'
import ComponentCard from '@/Components/ComponentCard.vue'
import PageBreadcrumb from '@/Components/Common/PageBreadcrumb.vue'

interface ExtendedProps extends SuratPermohonanPageProps {
    status: string | null
    canUploadProposal?: boolean
    uploadProposalBlockReason?: string
    kpActivity?: KpActivity[]
    proposal: any
    proposalStatus: {
        dosen: string | null
        koorpro: string | null
    }
    isProposalApproved: boolean
}

const props = defineProps<ExtendedProps>()

const {
    form,
    requestSuratPengantarKpForm,
    lastSurat,
    isFormDisabled,
    isSubmitDisabled,
    submitButtonText,
    isPengantarRequested,
    resolvedNamaMitra,
    resolvedAlamatMitra,
    submitSurat,
    requestSuratPengantarKp,
} = useSuratPermohonanKpActions(props)

const fileViewUrl = (type: string, suratId?: number) => {
    const id = suratId ?? lastSurat.value?.id
    if (!id) return '#'
    return route('pdf.surat-permohonan-kp.view-file', {
        suratPermohonanKp: id,
        type,
    })
}

// ── Card Status Proposal ──────────────────────────────────────────────────
type ProposalSummary = {
    header: string
    vueIcon: string
    title: string
    subtitle: string
    textTailwindClass: string
}

const normalizeStatus = (s?: string | null) => (s ?? '').toLowerCase()

const proposalSummary = computed<ProposalSummary>(() => {
    const header = 'Status Verifikasi Proposal'

    if (!props.proposal?.id) {
        return {
            header,
            vueIcon: 'hi-solid-cube',
            title: 'Belum ada proposal',
            subtitle: 'Ajukan Proposal KP untuk melanjutkan proses.',
            textTailwindClass: 'text-gray-500 dark:text-gray-400',
        }
    }

    if (props.isProposalApproved) {
        return {
            header,
            vueIcon: 'la-check-circle-solid',
            title: 'Proposal disetujui',
            subtitle: 'Verifikasi dosen & koorpro sudah lengkap.',
            textTailwindClass: 'text-success-500',
        }
    }

    const dosen = normalizeStatus(props.proposalStatus?.dosen)
    const koorpro = normalizeStatus(props.proposalStatus?.koorpro)

    const anyRejected =
        dosen.includes('tolak') ||
        dosen.includes('reject') ||
        koorpro.includes('tolak') ||
        koorpro.includes('reject')

    if (anyRejected) {
        return {
            header,
            vueIcon: 'la-times-circle-solid',
            title: 'Perlu perbaikan',
            subtitle: 'Proposal ditolak, silakan cek detail verifikasi.',
            textTailwindClass: 'text-error-500',
        }
    }

    return {
        header,
        vueIcon: 'la-hourglass-solid',
        title: 'Menunggu persetujuan',
        subtitle: 'Proposal sedang diproses oleh dosen/koorpro.',
        textTailwindClass: 'text-warning-500',
    }
})

// ── Card Surat Pengantar ──────────────────────────────────────────────────

const canRequestPengantar = computed(
    () =>
        lastSurat.value?.status === 'DITERIMA' &&
        !!lastSurat.value?.surat_permohonan_kp_path &&
        !isPengantarRequested.value,
)
</script>
