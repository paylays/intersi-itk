<template>
    <Head title="Penilaian Pembimbing Lapangan" />

    <AuthenticatedLayout>
        <PageBreadcrumb pageTitle="Penilaian Pembimbing Lapangan" />

        <div class="space-y-6">
            <!-- Navigation -->
            <div class="flex items-center justify-start max-w-2xl mx-auto">
                <Link
                    :href="route('pendaftaran-seminar-hasil-kp.index')"
                    class="flex items-center gap-2 text-sm font-medium text-gray-500 transition-colors hover:text-brand-500 dark:text-gray-400 dark:hover:text-brand-400"
                >
                    <v-icon name="hi-solid-arrow-left" scale="1" />
                    Kembali ke Pendaftaran Seminar Hasil KP
                </Link>
            </div>

            <!-- Main Content: Centered Layout -->
            <div class="max-w-2xl mx-auto">
                <ComponentCard
                    title="Form KP-003"
                    desc="Penilaian Pembimbing Lapangan"
                >
                    <template #action v-if="sudahDisimpan">
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full bg-success-50 px-3 py-1 text-xs font-medium text-success-600 dark:bg-success-900/20 dark:text-success-500"
                        >
                            <v-icon name="hi-solid-check-circle" scale="0.8" />
                            Data Tersimpan
                        </span>
                    </template>

                    <!-- Enhanced Alert/Instruction -->
                    <div
                        class="rounded-xl bg-brand-50 p-5 border border-brand-100 dark:bg-brand-900/20 dark:border-brand-800/50 mb-8"
                    >
                        <div class="flex gap-4">
                            <div
                                class="flex-shrink-0 flex items-center justify-center w-10 h-10 rounded-lg bg-brand-500 text-white shadow-brand-500/20 shadow-lg"
                            >
                                <v-icon
                                    name="hi-solid-information-circle"
                                    scale="1.2"
                                />
                            </div>
                            <div class="space-y-1">
                                <h5
                                    class="text-sm font-bold text-brand-900 dark:text-brand-200"
                                >
                                    Petunjuk Pengisian
                                </h5>
                                <p
                                    class="text-sm text-brand-700 dark:text-brand-300 leading-relaxed"
                                >
                                    Mohon lengkapi nama dan NIP/NIPH Pembimbing
                                    Lapangan Anda dengan benar. Data ini akan
                                    digunakan untuk men-<em>generate</em>
                                    dokumen <strong>Form KP-003</strong> resmi.
                                </p>
                            </div>
                        </div>
                    </div>

                    <form @submit.prevent="submitForm" class="space-y-6">
                        <!-- Nama Pembimbing Lapangan -->
                        <div class="grid grid-cols-1 gap-1.5">
                            <label
                                class="text-sm font-semibold text-gray-700 dark:text-gray-300"
                            >
                                Nama Lengkap Pembimbing Lapangan
                                <span class="text-error-500">*</span>
                            </label>
                            <div class="relative">
                                <span
                                    class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none transition-colors group-focus-within:text-brand-500"
                                >
                                    <v-icon name="hi-solid-users" scale="0.9" />
                                </span>
                                <input
                                    type="text"
                                    class="h-12 w-full rounded-xl border border-gray-200 bg-gray-50/30 pl-11 pr-4 text-sm text-gray-800 shadow-theme-xs transition-all placeholder:text-gray-400 focus:bg-white focus:border-brand-500 focus:outline-hidden focus:ring-4 focus:ring-brand-500/5 dark:border-gray-800 dark:bg-white/[0.03] dark:text-white dark:focus:border-brand-500 dark:focus:bg-transparent"
                                    :class="{
                                        'border-error-500 focus:border-error-500 focus:ring-error-500/10 dark:border-error-500':
                                            form.errors
                                                .nama_pembimbing_lapangan,
                                    }"
                                    placeholder="Contoh: Budi Santoso, S.T."
                                    v-model="form.nama_pembimbing_lapangan"
                                    required
                                />
                            </div>
                            <p
                                v-if="form.errors.nama_pembimbing_lapangan"
                                class="mt-1 text-xs font-medium text-error-500 flex items-center gap-1"
                            >
                                <v-icon
                                    name="hi-solid-exclamation-circle"
                                    scale="0.7"
                                />
                                {{ form.errors.nama_pembimbing_lapangan }}
                            </p>
                        </div>

                        <!-- NIP / NIPH Pembimbing Lapangan -->
                        <div class="grid grid-cols-1 gap-1.5">
                            <label
                                class="text-sm font-semibold text-gray-700 dark:text-gray-300 flex items-center justify-between"
                            >
                                <span>NIP / NIPH Pembimbing Lapangan</span>
                                <span
                                    class="text-[10px] px-2 py-0.5 rounded-md bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400 font-medium uppercase tracking-wider"
                                    >Opsional</span
                                >
                            </label>
                            <div class="relative">
                                <span
                                    class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"
                                >
                                    <v-icon
                                        name="hi-solid-identification"
                                        scale="0.9"
                                    />
                                </span>
                                <input
                                    type="text"
                                    class="h-12 w-full rounded-xl border border-gray-200 bg-gray-50/30 pl-11 pr-4 text-sm text-gray-800 shadow-theme-xs transition-all placeholder:text-gray-400 focus:bg-white focus:border-brand-500 focus:outline-hidden focus:ring-4 focus:ring-brand-500/5 dark:border-gray-800 dark:bg-white/[0.03] dark:text-white dark:focus:border-brand-500 dark:focus:bg-transparent"
                                    :class="{
                                        'border-error-500 focus:border-error-500 focus:ring-error-500/10 dark:border-error-500':
                                            form.errors.nip_pembimbing_lapangan,
                                    }"
                                    placeholder="Masukkan NIP atau NIPH dangan lengkap"
                                    v-model="form.nip_pembimbing_lapangan"
                                />
                            </div>
                            <p
                                v-if="form.errors.nip_pembimbing_lapangan"
                                class="mt-1 text-xs font-medium text-error-500 flex items-center gap-1"
                            >
                                <v-icon
                                    name="hi-solid-exclamation-circle"
                                    scale="0.7"
                                />
                                {{ form.errors.nip_pembimbing_lapangan }}
                            </p>
                        </div>

                        <!-- Actions Section: PDF & Submit -->
                        <div
                            class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-6 mt-2 border-t border-gray-100 dark:border-gray-800"
                        >
                            <!-- Left: PDF Link -->
                            <div class="w-full sm:w-auto">
                                <a
                                    v-if="sudahDisimpan"
                                    :href="route('pdf.view.form-kp003')"
                                    target="_blank"
                                    class="flex items-center gap-1.5 text-error-500 hover:underline text-sm font-semibold"
                                >
                                    <v-icon
                                        name="bi-file-earmark-pdf-fill"
                                        scale="0.9"
                                    />
                                    <span
                                        >Form KP-003 Penilaian Pembimbing
                                        Lapangan</span
                                    >
                                </a>
                                <span
                                    v-else
                                    class="flex items-center gap-1.5 text-gray-400 text-sm font-medium cursor-not-allowed"
                                    title="Data belum tersedia"
                                >
                                    <v-icon
                                        name="bi-file-earmark-pdf"
                                        scale="0.9"
                                    />
                                    <span
                                        >Form KP-003 Penilaian Pembimbing
                                        Lapangan</span
                                    >
                                </span>
                            </div>

                            <!-- Right: Submit Button -->
                            <button
                                type="submit"
                                class="w-full sm:w-auto flex items-center justify-center gap-2.5 px-8 py-3 text-sm font-bold text-white transition-all rounded-xl bg-brand-500 hover:bg-brand-600 hover:shadow-lg hover:shadow-brand-500/25 active:scale-95 disabled:opacity-60 disabled:cursor-not-allowed disabled:active:scale-100"
                                :disabled="form.processing"
                            >
                                <v-icon
                                    v-if="form.processing"
                                    name="hi-refresh"
                                    animation="spin"
                                    scale="1"
                                />
                                <v-icon v-else name="hi-solid-save" scale="1" />
                                {{
                                    sudahDisimpan
                                        ? 'Perbarui Perubahan'
                                        : 'Simpan Data'
                                }}
                            </button>
                        </div>
                    </form>
                </ComponentCard>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageBreadcrumb from '@/Components/Common/PageBreadcrumb.vue'
import ComponentCard from '@/Components/ComponentCard.vue'

interface KpCase {
    id: number
    mahasiswa?: {
        nama?: string
        nim?: string
        user?: { name?: string }
    }
    dosen?: {
        nama?: string
        nip?: string
        user?: { name?: string }
    }
    periode?: {
        nama_periode?: string
        tahun_akademik?: string
    }
    finalPengajuanMitra?: {
        nama_mitra?: string
        alamat_mitra?: string
    }
    mitra_final?: string | null
}

interface PenilaianPembimbingLapangan {
    id: number
    kp_case_id: number
    nama_pembimbing_lapangan: string
    nip_pembimbing_lapangan: string | null
    form_kp003_path: string | null
    nilai_laporan_kp: number | null
    nilai_kinerja: number | null
}

interface Props {
    kpCase: KpCase
    penilaianPembimbingLapangan: PenilaianPembimbingLapangan | null
}

const props = defineProps<Props>()
const page = usePage()

const flash = computed(() => (page.props.flash as any) ?? {})

const sudahDisimpan = computed(() => !!props.penilaianPembimbingLapangan?.id)

const form = useForm({
    nama_pembimbing_lapangan:
        props.penilaianPembimbingLapangan?.nama_pembimbing_lapangan ?? '',
    nip_pembimbing_lapangan:
        props.penilaianPembimbingLapangan?.nip_pembimbing_lapangan ?? '',
})

const submitForm = () => {
    form.post(route('kp.penilaian.pembimbing-lapangan.store'), {
        preserveScroll: true,
    })
}
</script>
