<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageBreadcrumb from '@/Components/Common/PageBreadcrumb.vue'
import PengajuanVerifikasiLaporanCard from '@/Components/Domain/Laporan/PengajuanVerifikasiLaporanCard.vue'
import RiwayatLaporan from '@/Components/Domain/Laporan/RiwayatLaporan.vue'

interface Props {
    laporan?: any | null
    laporanHistory?: any[]
    isLaporanApproved?: boolean
    laporanStatus?: { dosen: string | null; koorpro: string | null } | null

    canUploadLaporan?: boolean
    uploadLaporanBlockReason?: string
}

const props = defineProps<Props>()
</script>

<template>
    <Head title="Laporan KP" />

    <AuthenticatedLayout>
        <PageBreadcrumb pageTitle="Laporan KP" />

        <div class="space-y-6">
            <div class="flex items-center justify-start">
                <Link
                    :href="route('pendaftaran-seminar-hasil-kp.index')"
                    class="flex items-center gap-2 text-sm font-medium text-gray-500 transition-colors hover:text-brand-500 dark:text-gray-400 dark:hover:text-brand-400"
                >
                    <v-icon name="hi-solid-arrow-left" scale="1" />
                    Kembali ke Pendaftaran Seminar Hasil KP
                </Link>
            </div>

            <div class="grid grid-cols-1 gap-6 xl:grid-cols-5">
                <div class="xl:col-span-3 space-y-6">
                    <PengajuanVerifikasiLaporanCard
                        :isLaporanApproved="props.isLaporanApproved ?? false"
                        :laporanStatus="
                            props.laporanStatus ?? {
                                dosen: null,
                                koorpro: null,
                            }
                        "
                        :laporanId="props.laporan?.id"
                        :laporanHistory="props.laporanHistory ?? []"
                        :canUploadLaporan="props.canUploadLaporan ?? true"
                        :uploadLaporanBlockReason="
                            props.uploadLaporanBlockReason ?? ''
                        "
                    />
                </div>
                <div class="xl:col-span-2">
                    <RiwayatLaporan
                        :laporanHistory="props.laporanHistory ?? []"
                    />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
