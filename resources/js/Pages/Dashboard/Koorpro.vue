<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <div class="space-y-6">
            <!-- Welcome Section -->
            <WelcomeCard
                label="Dashboard Koordinator Prodi"
                :user-name="user.name"
                :active-periode="activePeriode"
                description="Awasi proses KP lintas mahasiswa, validasi tahapan penting, dan jaga ritme akademik tetap terarah."
                gradient-class="bg-linear-to-br from-rose-50 via-white to-orange-50"
                dark-gradient-class="dark:from-rose-500/10 dark:via-gray-900 dark:to-orange-500/10"
                label-color-class="text-rose-700 dark:text-rose-300"
            />

            <!-- Dosen Tasks (Only for Multi-Role) -->
            <div v-if="dosenData" class="space-y-6">
                <div class="flex items-center gap-3">
                    <div class="h-8 w-1.5 bg-emerald-600 rounded-full"></div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                        Tugas Pembimbing (Dosen)
                    </h2>
                </div>

                <div
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5"
                >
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
                                {{ dosenData.pendingTasks?.proposals ?? 0 }}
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
                                {{ dosenData.pendingTasks?.laporans ?? 0 }}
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
                                {{ dosenData.pendingTasks?.bimbingans ?? 0 }}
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
                                {{ dosenData.pendingTasks?.assessments ?? 0 }}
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
                            Input Nilai
                            <LucideArrowRight class="ml-1 w-4 h-4" />
                        </Link>
                        <div
                            class="absolute -right-4 -bottom-4 opacity-[0.03] dark:opacity-[0.05] group-hover:opacity-[0.08] transition-opacity"
                        >
                            <LucideCheckCircle class="w-32 h-32" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Urgent Actions Column -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-1.5 bg-rose-600 rounded-full"></div>
                        <h2
                            class="text-xl font-bold text-gray-900 dark:text-white"
                        >
                            Tugas Kritikal (Koorpro)
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- No Supervisor Card -->
                        <div
                            class="group relative overflow-hidden bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-xs hover:shadow-lg transition-all duration-300"
                        >
                            <div class="flex items-center justify-between mb-4">
                                <div
                                    class="p-3 bg-rose-50 dark:bg-rose-900/20 rounded-xl text-rose-600 dark:text-rose-400 group-hover:scale-110 transition-transform"
                                >
                                    <LucideUserPlus class="w-6 h-6" />
                                </div>
                                <span
                                    class="text-[10px] font-bold uppercase tracking-wider text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-900/30 px-2.5 py-1 rounded-full"
                                >
                                    Butuh Plotting
                                </span>
                            </div>
                            <div>
                                <h3
                                    class="text-3xl font-extrabold text-gray-900 dark:text-white"
                                >
                                    {{ criticalTasks?.noSupervisors ?? 0 }}
                                </h3>
                                <p
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-1"
                                >
                                    Mahasiswa Belum Berpembimbing
                                </p>
                            </div>
                            <Link
                                :href="route('penentuan-pembimbing.index')"
                                class="mt-6 flex items-center text-sm font-bold text-rose-600 dark:text-rose-400 hover:gap-2 transition-all"
                            >
                                Plotting Sekarang
                                <LucideArrowRight class="ml-1 w-4 h-4" />
                            </Link>
                        </div>

                        <!-- Validation Card -->
                        <div
                            class="group relative overflow-hidden bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-xs hover:shadow-lg transition-all duration-300"
                        >
                            <div class="flex items-center justify-between mb-4">
                                <div
                                    class="p-3 bg-orange-50 dark:bg-orange-900/20 rounded-xl text-orange-600 dark:text-orange-400 group-hover:scale-110 transition-transform"
                                >
                                    <LucideShieldCheck class="w-6 h-6" />
                                </div>
                                <span
                                    class="text-[10px] font-bold uppercase tracking-wider text-orange-600 dark:text-orange-400 bg-orange-50 dark:bg-orange-900/30 px-2.5 py-1 rounded-full"
                                >
                                    Validasi Akhir
                                </span>
                            </div>
                            <div>
                                <h3
                                    class="text-3xl font-extrabold text-gray-900 dark:text-white"
                                >
                                    {{ criticalTasks?.pendingValidations ?? 0 }}
                                </h3>
                                <p
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-1"
                                >
                                    Dokumen Menunggu Validasi
                                </p>
                            </div>
                            <Link
                                :href="route('kp.verifikasi.dokumen.index')"
                                class="mt-6 flex items-center text-sm font-bold text-orange-600 dark:text-orange-400 hover:gap-2 transition-all"
                            >
                                Validasi Sekarang
                                <LucideArrowRight class="ml-1 w-4 h-4" />
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Master Data Column -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-1.5 bg-slate-600 rounded-full"></div>
                        <h2
                            class="text-xl font-bold text-gray-900 dark:text-white"
                        >
                            Data Master
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 gap-5">
                        <div
                            class="bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-xs flex items-center justify-between group"
                        >
                            <div class="flex items-center gap-4">
                                <div
                                    class="p-3 bg-slate-50 dark:bg-slate-900/20 rounded-xl text-slate-600 dark:text-slate-400"
                                >
                                    <LucideUsers class="w-6 h-6" />
                                </div>
                                <div>
                                    <p
                                        class="text-sm font-medium text-gray-500 dark:text-gray-400"
                                    >
                                        Total Dosen
                                    </p>
                                    <h4
                                        class="text-xl font-bold text-gray-900 dark:text-white"
                                    >
                                        {{ masterData?.totalDosen ?? 0 }}
                                    </h4>
                                </div>
                            </div>
                            <Link
                                :href="route('master.dosen.index')"
                                class="p-2 opacity-0 group-hover:opacity-100 transition-opacity text-slate-400 hover:text-slate-600"
                            >
                                <LucideArrowRight class="w-5 h-5" />
                            </Link>
                        </div>

                        <div
                            class="bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-xs flex items-center justify-between group"
                        >
                            <div class="flex items-center gap-4">
                                <div
                                    class="p-3 bg-slate-50 dark:bg-slate-900/20 rounded-xl text-slate-600 dark:text-slate-400"
                                >
                                    <LucideGraduationCap class="w-6 h-6" />
                                </div>
                                <div>
                                    <p
                                        class="text-sm font-medium text-gray-500 dark:text-gray-400"
                                    >
                                        Mahasiswa Aktif (Periode Ini)
                                    </p>
                                    <h4
                                        class="text-xl font-bold text-gray-900 dark:text-white"
                                    >
                                        {{ masterData?.activeMahasiswa ?? 0 }}
                                    </h4>
                                </div>
                            </div>
                            <Link
                                :href="route('master.mahasiswa.index')"
                                class="p-2 opacity-0 group-hover:opacity-100 transition-opacity text-slate-400 hover:text-slate-600"
                            >
                                <LucideArrowRight class="w-5 h-5" />
                            </Link>
                        </div>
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
    LucideUserPlus,
    LucideShieldCheck,
    LucideUsers,
    LucideGraduationCap,
    LucideArrowRight,
    LucideFileText,
    LucideBookOpen,
    LucideMessagesSquare,
    LucideCheckCircle,
} from 'lucide-vue-next'

type Tone = 'neutral' | 'info' | 'warning' | 'success' | 'danger'

interface CriticalTasks {
    noSupervisors: number
    pendingValidations: number
}

interface MasterData {
    totalDosen: number
    activeMahasiswa: number
}

interface KoorproDashboardProps {
    user: {
        name: string
    }
    activePeriode: {
        label: string
        status: string
        color: Tone
    }
    criticalTasks: CriticalTasks | null
    masterData: MasterData | null
    dosenData: any | null
}

withDefaults(defineProps<KoorproDashboardProps>(), {
    activePeriode: () => ({
        label: 'Belum ada periode aktif',
        status: 'Non-Aktif',
        color: 'warning',
    }),
})
</script>
