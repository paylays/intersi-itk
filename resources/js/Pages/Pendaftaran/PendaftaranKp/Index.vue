<template>
    <Head title="Pendaftaran KP" />

    <AuthenticatedLayout>
        <PageBreadcrumb pageTitle="Pendaftaran KP" />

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

            <!-- === ROW 2: CONTENT === -->
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
                <!-- LEFT COLUMN: Form Pendaftaran -->
                <div class="xl:col-span-2 space-y-6">
                    <!-- CARD: Form Pendaftaran -->
                    <ComponentCard title="Form Pendaftaran Kerja Praktik">
                        <PendaftaranKpForm
                            :form="form"
                            :status="statusPendaftaran"
                            :is-form-disabled="isFormDisabled"
                            :submit-button-text="submitButtonText"
                            :show-submit-button="true"
                            :is-submit-disabled="isSubmitDisabled"
                            @submit="submitPendaftaran"
                        />
                    </ComponentCard>
                </div>

                <!-- RIGHT COLUMN: Profile Dosen Pembimbing -->
                <div class="xl:col-span-1">
                    <div
                        class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] lg:p-6"
                    >
                        <div class="flex flex-col items-center">
                            <div class="relative w-28 h-28 mb-5">
                                <div
                                    class="w-full h-full overflow-hidden border-2 border-white rounded-full shadow-theme-md dark:border-gray-800"
                                >
                                    <img
                                        :src="
                                            dosenPembimbing.photo ||
                                            '/images/user/user-01.jpg'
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

            <!-- === ROW 3: Log Activity === -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <!-- Riwayat Pendaftaran KP -->
                <ActivityCard
                    :activities="props.kpActivities"
                    mode="pendaftaran-kp"
                >
                    <template #subtitle> (UTC+8) </template>
                </ActivityCard>

                <!-- Riwayat Penentuan Pembimbing -->
                <ActivityCard
                    :activities="props.kpActivities"
                    mode="penentuan-pembimbing"
                >
                    <template #subtitle> (UTC+8) </template>
                </ActivityCard>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { computed } from 'vue'

import PageBreadcrumb from '@/Components/Common/PageBreadcrumb.vue'
import Alert from '@/Components/Common/Alert.vue'
import PendaftaranKpForm from '@/Components/Domain/Pendaftaran/PendaftaranKpForm.vue'
import ActivityCard from '@/Components/ActivityCard.vue'
import ComponentCard from '@/Components/ComponentCard.vue'

import {
    usePendaftaranKpActions,
    type PendaftaranPageProps,
} from '@/Composables/Pendaftaran/usePendaftaranKpActions'
import { useFormatDate } from '@/Composables/useFormatDate'
import { usePhotoUrl } from '@/Composables/usePhotoUrl'

const props = defineProps<PendaftaranPageProps>()

const {
    form,
    statusPendaftaran,
    isFormDisabled,
    isSubmitDisabled,
    submitButtonText,
    submitPendaftaran,
} = usePendaftaranKpActions(props)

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

const dosenPhoto = computed(() => props.kpCase?.dosen?.photo ?? null)
const { photoUrl: dosenPhotoUrl } = usePhotoUrl(dosenPhoto)

const dosenPembimbing = computed(() => ({
    nama_dosen: props.kpCase?.dosen?.nama_dosen ?? 'Belum Ditentukan',
    photo: dosenPhotoUrl.value,
}))
</script>

<style scoped>
.op-8 {
    opacity: 0.8;
}
.op-1 {
    opacity: 0.1;
}
</style>
