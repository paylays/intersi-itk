<template>
    <Head title="Seminar Hasil KP" />

    <AuthenticatedLayout>
        <PageBreadcrumb pageTitle="Seminar Hasil KP" />

        <div class="space-y-6">
            <!-- === ROW 1: INFORMASI JADWAL === -->
            <div v-if="jadwalAlertInfo">
                <Alert
                    :variant="jadwalAlertInfo.variant"
                    :title="jadwalAlertInfo.title"
                    :message="jadwalAlertInfo.message"
                    dismissible
                />
            </div>

            <!-- ROW 2: CONTENT -->
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
                <!-- LEFT COLUMN: Form Pendaftaran Seminar Hasil KP-->
                <div class="xl:col-span-2 space-y-6">
                    <ComponentCard title="Form Pendaftaran Seminar Hasil KP">
                        <PendaftaranSeminarHasilKpForm
                            :form="form"
                            :status="pendaftaran?.status"
                            :is-form-disabled="isFormDisabled"
                            :submit-button-text="submitButtonText"
                            :show-submit-button="true"
                            :is-submit-disabled="isSubmitDisabled"
                            :is-form-kp004-available="isFormKp004Available"
                            :file-view-url="fileViewUrl"
                            :seminar-id="pendaftaran?.id"
                            :surat-selesai-kp-available="
                                !!pendaftaran?.surat_selesai_kp_path
                            "
                            :sertifikat-selesai-kp-available="
                                !!pendaftaran?.sertifikat_selesai_kp_path
                            "
                            @submit="submitPendaftaran"
                        />
                    </ComponentCard>
                </div>

                <!-- RIGHT COLUMN: Verifikasi Laporan & Status Kelulusan -->
                <div class="xl:col-span-1 space-y-6">
                    <ComponentCard title="Verifikasi Laporan KP">
                        <div
                            class="flex flex-col items-center justify-center p-2 text-center"
                        >
                            <div class="mb-4">
                                <v-icon
                                    :name="laporanSummary.vueIcon"
                                    scale="3"
                                    :class="laporanSummary.textTailwindClass"
                                />
                            </div>
                            <h4
                                :class="[
                                    'text-lg font-semibold mb-1',
                                    laporanSummary.textTailwindClass,
                                ]"
                            >
                                {{ laporanSummary.title }}
                            </h4>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ laporanSummary.subtitle }}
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
                                    :href="route('laporan.index')"
                                    class="block text-sm font-medium text-brand-500 hover:text-brand-600 hover:underline dark:text-brand-400"
                                >
                                    Lihat Detail
                                </Link>
                            </div>
                        </div>
                    </ComponentCard>

                    <ComponentCard title="Status Kelulusan KP">
                        <div
                            class="flex flex-col items-center justify-center p-2 text-center"
                        >
                            <div class="mb-4">
                                <v-icon
                                    :name="kelulusanKpSummary.vueIcon"
                                    scale="3"
                                    :class="
                                        kelulusanKpSummary.textTailwindClass
                                    "
                                />
                            </div>
                            <h4
                                :class="[
                                    'text-lg font-semibold mb-1',
                                    kelulusanKpSummary.textTailwindClass,
                                ]"
                            >
                                {{ kelulusanKpSummary.title }}
                            </h4>
                        </div>
                    </ComponentCard>
                </div>
            </div>

            <!-- === ROW 3: Log Activity === -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <!-- Riwayat Pendaftaran Seminar Hasil KP -->
                <ActivityCard
                    :activities="props.kpActivities || []"
                    mode="pendaftaran-seminar-hasil-kp"
                    :fileViewUrl="fileViewUrl"
                >
                    <template #subtitle> (UTC+8) </template>
                </ActivityCard>

                <!-- Riwayat Verifikasi Laporan -->
                <ActivityCard
                    :activities="props.kpActivities || []"
                    mode="verifikasi-laporan"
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
import PendaftaranSeminarHasilKpForm from '@/Components/Domain/Pendaftaran/PendaftaranSeminarHasilKpForm.vue'

import {
    usePendaftaranSeminarHasilKpActions,
    type PendaftaranSeminarHasilKpPageProps,
} from '@/Composables/Pendaftaran/usePendaftaranSeminarHasilKpActions'
import { useFormatDate } from '@/Composables/useFormatDate'
import Alert from '@/Components/Common/Alert.vue'
import ActivityCard from '@/Components/ActivityCard.vue'
import PageBreadcrumb from '@/Components/Common/PageBreadcrumb.vue'
import ComponentCard from '@/Components/ComponentCard.vue'
import type { KpActivity } from '@/types'

interface ExtendedProps extends PendaftaranSeminarHasilKpPageProps {
    kpActivities: KpActivity[]
    laporan: any
    laporanStatus: {
        dosen: string | null
        koorpro: string | null
    }
    isLaporanApproved: boolean
    hasLulusKp?: boolean
}

const props = defineProps<ExtendedProps>()

const {
    form,
    isFormDisabled,
    isSubmitDisabled,
    isFormKp004Available,
    submitButtonText,
    submitPendaftaran,
} = usePendaftaranSeminarHasilKpActions(props)

const pendaftaran = computed(() => props.pendaftaran)
const { formatDate } = useFormatDate()

const jadwalAlertInfo = computed(() => {
    const periodeLabel = props.jadwalInfo.periode
        ? `${props.jadwalInfo.periode.semester?.toUpperCase()} ${props.jadwalInfo.periode.tahun_akademik}`
        : null
    const tglBuka = props.jadwalInfo.jadwal?.tgl_buka
        ? formatDate(props.jadwalInfo.jadwal.tgl_buka)
        : '-'
    const tglTutup = props.jadwalInfo.jadwal?.tgl_tutup
        ? formatDate(props.jadwalInfo.jadwal.tgl_tutup)
        : '-'

    if (props.jadwalInfo.status) {
        return {
            variant: 'success' as const,
            title: `Periode Aktif (${periodeLabel})`,
            message: `Pendaftaran Dibuka: ${tglBuka} s/d ${tglTutup}`,
        }
    } else {
        if (periodeLabel) {
            return {
                variant: 'error' as const,
                title: `Periode Aktif (${periodeLabel})`,
                message: `Pendaftaran Dibuka: ${tglBuka} s/d ${tglTutup}`,
            }
        }
        return {
            variant: 'error' as const,
            title: 'Periode Non-Aktif',
            message: 'Pendaftaran Dibuka: - s/d -',
        }
    }
})

// ── Card Status Laporan ──────────────────────────────────────────────────
type LaporanSummary = {
    header: string
    vueIcon: string
    title: string
    subtitle: string
    textTailwindClass: string
}

const normalizeStatus = (s?: string | null) => (s ?? '').toLowerCase()

const laporanSummary = computed<LaporanSummary>(() => {
    const header = 'Status Verifikasi Laporan'

    if (!props.laporan?.id) {
        return {
            header,
            vueIcon: 'hi-solid-cube',
            title: 'Belum ada laporan',
            subtitle: 'Ajukan Laporan KP untuk melanjutkan proses.',
            textTailwindClass: 'text-gray-500 dark:text-gray-400',
        }
    }

    if (props.isLaporanApproved) {
        return {
            header,
            vueIcon: 'la-check-circle-solid',
            title: 'Laporan disetujui',
            subtitle: 'Verifikasi dosen & koorpro sudah lengkap.',
            textTailwindClass: 'text-success-500',
        }
    }

    const dosen = normalizeStatus(props.laporanStatus?.dosen)
    const koorpro = normalizeStatus(props.laporanStatus?.koorpro)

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
            subtitle: 'Laporan ditolak, silakan cek detail verifikasi.',
            textTailwindClass: 'text-error-500',
        }
    }

    return {
        header,
        vueIcon: 'la-hourglass-solid',
        title: 'Menunggu persetujuan',
        subtitle: 'Laporan sedang diproses oleh dosen/koorpro.',
        textTailwindClass: 'text-warning-500',
    }
})

const kelulusanKpSummary = computed(() => {
    const status = props.kpCase?.status_kp ?? 'BELUM_KP'

    if (status === 'LULUS_KP') {
        return {
            vueIcon: 'la-check-circle-solid',
            title: 'Lulus KP',
            textTailwindClass: 'text-success-500',
        }
    }

    if (status === 'TIDAK_LULUS_KP') {
        return {
            vueIcon: 'la-times-circle-solid',
            title: 'Tidak Lulus KP',
            textTailwindClass: 'text-error-500',
        }
    }

    return {
        vueIcon: 'la-hourglass-solid',
        title: 'Belum KP',
        textTailwindClass: 'text-warning-500',
    }
})

const fileViewUrl = (type: string, pendaftaranId?: number) => {
    const id = pendaftaranId ?? props.pendaftaran?.id
    if (!id) return '#'

    return route('pdf.pendaftaran.seminar.hasil.kp.view-file', {
        pendaftaranSeminarHasilKp: id,
        type,
    })
}
</script>
