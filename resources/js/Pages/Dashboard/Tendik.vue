<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <div class="space-y-6">
            <!-- Welcome Section -->
            <WelcomeCard
                label="Dashboard Tendik"
                :user-name="user.name"
                :active-periode="activePeriode"
                description="Kelola administrasi KP dengan alur yang rapi, cepat, dan mudah dipantau setiap saat."
                gradient-class="bg-linear-to-br from-violet-50 via-white to-indigo-50"
                dark-gradient-class="dark:from-violet-500/10 dark:via-gray-900 dark:to-indigo-500/10"
                label-color-class="text-violet-700 dark:text-violet-300"
            />

            <!-- Section Title -->
            <div class="flex items-center gap-3 mb-2">
                <div class="h-8 w-1.5 bg-violet-600 rounded-full"></div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                    Antrean Administrasi
                </h2>
            </div>

            <!-- Admin Queue Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <!-- Pendaftaran KP Queue -->
                <div
                    class="group relative overflow-hidden bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-xs hover:shadow-lg transition-all duration-300"
                >
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="p-3 bg-amber-50 dark:bg-amber-900/20 rounded-xl text-amber-600 dark:text-amber-400 group-hover:scale-110 transition-transform"
                        >
                            <LucideFileText class="w-6 h-6" />
                        </div>
                        <span
                            class="text-[10px] font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400 bg-amber-50 dark:bg-amber-900/30 px-2.5 py-1 rounded-full"
                        >
                            Perlu Dicek
                        </span>
                    </div>
                    <div>
                        <h3
                            class="text-3xl font-extrabold text-gray-900 dark:text-white"
                        >
                            {{ adminQueue?.pendaftaran ?? 0 }}
                        </h3>
                        <p
                            class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-1"
                        >
                            Pendaftaran KP Baru
                        </p>
                    </div>
                    <Link
                        :href="route('kp.pendaftaran.index')"
                        class="mt-6 flex items-center text-sm font-bold text-violet-600 dark:text-violet-400 hover:gap-2 transition-all"
                    >
                        Verifikasi Sekarang
                        <LucideArrowRight class="ml-1 w-4 h-4" />
                    </Link>
                    <div
                        class="absolute -right-4 -bottom-4 opacity-[0.03] dark:opacity-[0.05] group-hover:opacity-[0.08] transition-opacity"
                    >
                        <LucideFileText class="w-32 h-32" />
                    </div>
                </div>

                <!-- Surat Permohonan Queue -->
                <div
                    class="group relative overflow-hidden bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-xs hover:shadow-lg transition-all duration-300"
                >
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded-xl text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform"
                        >
                            <LucideMail class="w-6 h-6" />
                        </div>
                        <span
                            class="text-[10px] font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 px-2.5 py-1 rounded-full"
                        >
                            Butuh Respon
                        </span>
                    </div>
                    <div>
                        <h3
                            class="text-3xl font-extrabold text-gray-900 dark:text-white"
                        >
                            {{ adminQueue?.surat ?? 0 }}
                        </h3>
                        <p
                            class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-1"
                        >
                            Surat Permohonan/Pengantar
                        </p>
                    </div>
                    <Link
                        :href="route('kp.surat.permohonan.index')"
                        class="mt-6 flex items-center text-sm font-bold text-violet-600 dark:text-violet-400 hover:gap-2 transition-all"
                    >
                        Proses Surat
                        <LucideArrowRight class="ml-1 w-4 h-4" />
                    </Link>
                    <div
                        class="absolute -right-4 -bottom-4 opacity-[0.03] dark:opacity-[0.05] group-hover:opacity-[0.08] transition-opacity"
                    >
                        <LucideMail class="w-32 h-32" />
                    </div>
                </div>

                <!-- Seminar Hasil Queue -->
                <div
                    class="group relative overflow-hidden bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-xs hover:shadow-lg transition-all duration-300"
                >
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="p-3 bg-indigo-50 dark:bg-indigo-900/20 rounded-xl text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform"
                        >
                            <LucidePresentation class="w-6 h-6" />
                        </div>
                        <span
                            class="text-[10px] font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/30 px-2.5 py-1 rounded-full"
                        >
                            Verifikasi Seminar
                        </span>
                    </div>
                    <div>
                        <h3
                            class="text-3xl font-extrabold text-gray-900 dark:text-white"
                        >
                            {{ adminQueue?.seminar ?? 0 }}
                        </h3>
                        <p
                            class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-1"
                        >
                            Pendaftaran Seminar Hasil
                        </p>
                    </div>
                    <Link
                        :href="route('pendaftaran-seminar-hasil-kp.index')"
                        class="mt-6 flex items-center text-sm font-bold text-violet-600 dark:text-violet-400 hover:gap-2 transition-all"
                    >
                        Validasi Berkas
                        <LucideArrowRight class="ml-1 w-4 h-4" />
                    </Link>
                    <div
                        class="absolute -right-4 -bottom-4 opacity-[0.03] dark:opacity-[0.05] group-hover:opacity-[0.08] transition-opacity"
                    >
                        <LucidePresentation class="w-32 h-32" />
                    </div>
                </div>
            </div>

            <!-- Finalization Section -->
            <div class="flex items-center gap-3 mt-8 mb-2">
                <div class="h-8 w-1.5 bg-emerald-600 rounded-full"></div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                    Penyelesaian KP
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <div
                    class="group relative overflow-hidden bg-white dark:bg-gray-800 p-8 rounded-3xl border border-gray-100 dark:border-gray-700 shadow-xs hover:shadow-lg transition-all duration-300"
                >
                    <div
                        class="flex flex-col md:flex-row md:items-center gap-8"
                    >
                        <div
                            class="flex-shrink-0 w-20 h-20 bg-emerald-50 dark:bg-emerald-900/20 rounded-2xl flex items-center justify-center text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform"
                        >
                            <LucideCheckCircle class="w-10 h-10" />
                        </div>
                        <div class="flex-1">
                            <h3
                                class="text-2xl font-bold text-gray-900 dark:text-white mb-2"
                            >
                                Finalisasi Berita Acara
                            </h3>
                            <p
                                class="text-gray-500 dark:text-gray-400 leading-relaxed"
                            >
                                Terdapat
                                <span
                                    class="font-bold text-emerald-600 dark:text-emerald-400"
                                    >{{ finalizationReady }}</span
                                >
                                mahasiswa yang nilainya sudah lengkap dan siap
                                untuk difinalisasi kelulusannya.
                            </p>
                            <Link
                                :href="route('kp.penilaian.index')"
                                class="mt-6 inline-flex items-center px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl transition-all shadow-md shadow-emerald-200 dark:shadow-none"
                            >
                                Proses Finalisasi
                                <LucideArrowRight class="ml-2 w-4 h-4" />
                            </Link>
                        </div>
                    </div>
                    <div
                        class="absolute -right-8 -bottom-8 opacity-[0.03] dark:opacity-[0.05] group-hover:opacity-[0.08] transition-opacity"
                    >
                        <LucideCheckCircle class="w-48 h-48" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import WelcomeCard from '@/Components/Dashboard/WelcomeCard.vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import {
    LucideFileText,
    LucideMail,
    LucidePresentation,
    LucideCheckCircle,
    LucideArrowRight,
} from 'lucide-vue-next'

type Tone = 'neutral' | 'info' | 'warning' | 'success' | 'danger'

interface AdminQueue {
    pendaftaran: number
    surat: number
    seminar: number
}

interface TendikDashboardProps {
    user: {
        name: string
    }
    activePeriode: {
        label: string
        status: string
        color: Tone
    }
    adminQueue: AdminQueue | null
    finalizationReady: number
}

withDefaults(defineProps<TendikDashboardProps>(), {
    activePeriode: () => ({
        label: 'Belum ada periode aktif',
        status: 'Non-Aktif',
        color: 'warning',
    }),
    finalizationReady: 0,
})
</script>
