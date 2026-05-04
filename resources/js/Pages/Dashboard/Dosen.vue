<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <div class="space-y-6">
            <!-- Welcome Section -->
            <WelcomeCard
                label="Dashboard Dosen"
                :user-name="user.name"
                :active-periode="activePeriode"
                description="Kelola bimbingan, pantau kemajuan mahasiswa, dan tinjau agenda KP dengan lebih cepat."
                gradient-class="bg-linear-to-br from-emerald-50 via-white to-teal-50"
                dark-gradient-class="dark:from-emerald-500/10 dark:via-gray-900 dark:to-teal-500/10"
                label-color-class="text-emerald-700 dark:text-emerald-300"
            />

            <!-- Pending Tasks / Antrean Verifikasi -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                <!-- Proposal Queue -->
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
                            Butuh Verifikasi
                        </span>
                    </div>
                    <div>
                        <h3
                            class="text-3xl font-extrabold text-gray-900 dark:text-white"
                        >
                            {{ pendingTasks?.proposals ?? 0 }}
                        </h3>
                        <p
                            class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-1"
                        >
                            Proposal KP Menunggu
                        </p>
                    </div>
                    <Link
                        :href="route('kp.verifikasi.dokumen.index')"
                        class="mt-6 flex items-center text-sm font-bold text-emerald-600 dark:text-emerald-400 hover:gap-2 transition-all"
                    >
                        Tinjau Sekarang
                        <LucideArrowRight class="ml-1 w-4 h-4" />
                    </Link>
                    <div
                        class="absolute -right-4 -bottom-4 opacity-[0.03] dark:opacity-[0.05] group-hover:opacity-[0.08] transition-opacity"
                    >
                        <LucideFileText class="w-32 h-32" />
                    </div>
                </div>

                <!-- Laporan Queue -->
                <div
                    class="group relative overflow-hidden bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-xs hover:shadow-lg transition-all duration-300"
                >
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded-xl text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform"
                        >
                            <LucideBookOpen class="w-6 h-6" />
                        </div>
                        <span
                            class="text-[10px] font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 px-2.5 py-1 rounded-full"
                        >
                            Butuh Verifikasi
                        </span>
                    </div>
                    <div>
                        <h3
                            class="text-3xl font-extrabold text-gray-900 dark:text-white"
                        >
                            {{ pendingTasks?.laporans ?? 0 }}
                        </h3>
                        <p
                            class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-1"
                        >
                            Laporan KP Menunggu
                        </p>
                    </div>
                    <Link
                        :href="route('kp.verifikasi.dokumen.index')"
                        class="mt-6 flex items-center text-sm font-bold text-emerald-600 dark:text-emerald-400 hover:gap-2 transition-all"
                    >
                        Tinjau Sekarang
                        <LucideArrowRight class="ml-1 w-4 h-4" />
                    </Link>
                    <div
                        class="absolute -right-4 -bottom-4 opacity-[0.03] dark:opacity-[0.05] group-hover:opacity-[0.08] transition-opacity"
                    >
                        <LucideBookOpen class="w-32 h-32" />
                    </div>
                </div>

                <!-- Bimbingan Queue -->
                <div
                    class="group relative overflow-hidden bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-xs hover:shadow-lg transition-all duration-300"
                >
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="p-3 bg-rose-50 dark:bg-rose-900/20 rounded-xl text-rose-600 dark:text-rose-400 group-hover:scale-110 transition-transform"
                        >
                            <LucideMessagesSquare class="w-6 h-6" />
                        </div>
                        <span
                            class="text-[10px] font-bold uppercase tracking-wider text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-900/30 px-2.5 py-1 rounded-full"
                        >
                            Belum Selesai
                        </span>
                    </div>
                    <div>
                        <h3
                            class="text-3xl font-extrabold text-gray-900 dark:text-white"
                        >
                            {{ pendingTasks?.bimbingans ?? 0 }}
                        </h3>
                        <p
                            class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-1"
                        >
                            Catatan Belum Diverifikasi
                        </p>
                    </div>
                    <Link
                        :href="route('bimbingan.dosen.index')"
                        class="mt-6 flex items-center text-sm font-bold text-emerald-600 dark:text-emerald-400 hover:gap-2 transition-all"
                    >
                        Verifikasi Masal
                        <LucideArrowRight class="ml-1 w-4 h-4" />
                    </Link>
                    <div
                        class="absolute -right-4 -bottom-4 opacity-[0.03] dark:opacity-[0.05] group-hover:opacity-[0.08] transition-opacity"
                    >
                        <LucideMessagesSquare class="w-32 h-32" />
                    </div>
                </div>

                <!-- Penilaian Queue -->
                <div
                    class="group relative overflow-hidden bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-xs hover:shadow-lg transition-all duration-300"
                >
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="p-3 bg-emerald-50 dark:bg-emerald-900/20 rounded-xl text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform"
                        >
                            <LucideCheckCircle class="w-6 h-6" />
                        </div>
                        <span
                            class="text-[10px] font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-900/30 px-2.5 py-1 rounded-full"
                        >
                            Siap Dinilai
                        </span>
                    </div>
                    <div>
                        <h3
                            class="text-3xl font-extrabold text-gray-900 dark:text-white"
                        >
                            {{ pendingTasks?.assessments ?? 0 }}
                        </h3>
                        <p
                            class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-1"
                        >
                            Mahasiswa Siap Dinilai
                        </p>
                    </div>
                    <Link
                        :href="route('penilaian-dosen.index')"
                        class="mt-6 flex items-center text-sm font-bold text-emerald-600 dark:text-emerald-400 hover:gap-2 transition-all"
                    >
                        Input Nilai <LucideArrowRight class="ml-1 w-4 h-4" />
                    </Link>
                    <div
                        class="absolute -right-4 -bottom-4 opacity-[0.03] dark:opacity-[0.05] group-hover:opacity-[0.08] transition-opacity"
                    >
                        <LucideCheckCircle class="w-32 h-32" />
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
    LucideBookOpen,
    LucideMessagesSquare,
    LucideArrowRight,
    LucideCheckCircle,
} from 'lucide-vue-next'

type Tone = 'neutral' | 'info' | 'warning' | 'success' | 'danger'

interface PendingTasks {
    proposals: number
    laporans: number
    bimbingans: number
    assessments: number
}

interface DosenDashboardProps {
    user: {
        name: string
    }
    activePeriode: {
        label: string
        status: string
        color: Tone
    }
    pendingTasks: PendingTasks | null
}

withDefaults(defineProps<DosenDashboardProps>(), {
    activePeriode: () => ({
        label: 'Belum ada periode aktif',
        status: 'Non-Aktif',
        color: 'warning',
    }),
})
</script>
