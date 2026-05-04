<template>
    <div class="space-y-6">
        <!-- NIM Mahasiswa -->
        <div class="flex flex-col gap-2">
            <label class="text-sm font-bold text-gray-700 dark:text-gray-400">
                NIM Mahasiswa <span class="text-error-500">*</span>
            </label>
            <input
                v-model="form.nim"
                type="text"
                placeholder="Contoh: 10221001"
                class="dark:bg-dark-900 h-12 w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-sm text-gray-800 outline-none transition-all focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900/50 dark:text-white/90 dark:focus:border-brand-800"
                :class="{
                    'border-error-500 focus:border-error-500 focus:ring-error-500/10':
                        form.errors.nim,
                }"
            />
            <p
                v-if="form.errors.nim"
                class="mt-1 text-xs font-medium text-error-500"
            >
                {{ form.errors.nim }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Periode -->
            <div class="flex flex-col gap-2">
                <label
                    class="text-sm font-bold text-gray-700 dark:text-gray-400"
                >
                    Periode <span class="text-error-500">*</span>
                </label>
                <div class="relative">
                    <select
                        v-model="form.periode_id"
                        class="dark:bg-dark-900 h-12 w-full appearance-none rounded-xl border border-gray-200 bg-gray-50/50 bg-none px-4 py-3 pr-11 text-sm text-gray-800 outline-none transition-all focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900/50 dark:text-white/90 dark:focus:border-brand-800"
                        :class="{
                            'border-error-500 focus:border-error-500 focus:ring-error-500/10':
                                form.errors.periode_id,
                        }"
                    >
                        <option value="" disabled>Pilih Periode</option>
                        <option
                            v-for="periode in periodes"
                            :key="periode.id"
                            :value="String(periode.id)"
                        >
                            {{
                                periode.nama_periode ||
                                `${periode.tahun_akademik} (${periode.semester})`
                            }}
                        </option>
                    </select>
                    <span
                        class="absolute z-30 text-gray-500 -translate-y-1/2 pointer-events-none right-4 top-1/2 dark:text-gray-400"
                    >
                        <svg
                            class="stroke-current"
                            width="20"
                            height="20"
                            viewBox="0 0 20 20"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </span>
                </div>
                <p
                    v-if="form.errors.periode_id"
                    class="mt-1 text-xs font-medium text-error-500"
                >
                    {{ form.errors.periode_id }}
                </p>
            </div>

            <!-- Hasil Konversi -->
            <div class="flex flex-col gap-2">
                <label
                    class="text-sm font-bold text-gray-700 dark:text-gray-400"
                >
                    Hasil Konversi <span class="text-error-500">*</span>
                </label>
                <div class="relative">
                    <select
                        v-model="form.status_kp"
                        class="dark:bg-dark-900 h-12 w-full appearance-none rounded-xl border border-gray-200 bg-gray-50/50 bg-none px-4 py-3 pr-11 text-sm text-gray-800 outline-none transition-all focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900/50 dark:text-white/90 dark:focus:border-brand-800"
                        :class="{
                            'border-error-500 focus:border-error-500 focus:ring-error-500/10':
                                form.errors.status_kp,
                        }"
                    >
                        <option value="LULUS_KP">Lulus KP</option>
                        <option value="TIDAK_LULUS_KP">Tidak Lulus KP</option>
                    </select>
                    <span
                        class="absolute z-30 text-gray-500 -translate-y-1/2 pointer-events-none right-4 top-1/2 dark:text-gray-400"
                    >
                        <svg
                            class="stroke-current"
                            width="20"
                            height="20"
                            viewBox="0 0 20 20"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </span>
                </div>
                <p
                    v-if="form.errors.status_kp"
                    class="mt-1 text-xs font-medium text-error-500"
                >
                    {{ form.errors.status_kp }}
                </p>
            </div>
        </div>

        <!-- Catatan Konversi -->
        <div class="flex flex-col gap-2">
            <label class="text-sm font-bold text-gray-700 dark:text-gray-400">
                Catatan Konversi
                <span class="text-gray-400 font-normal text-xs ml-1"
                    >(Opsional)</span
                >
            </label>
            <textarea
                v-model="form.konversi_magang_note"
                rows="3"
                placeholder="Tuliskan dasar keputusan konversi magang..."
                class="dark:bg-dark-900 w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-sm text-gray-800 outline-none transition-all focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900/50 dark:text-white/90 dark:focus:border-brand-800 resize-none"
                :class="{
                    'border-error-500 focus:border-error-500 focus:ring-error-500/10':
                        form.errors.konversi_magang_note,
                }"
            ></textarea>
            <p
                v-if="form.errors.konversi_magang_note"
                class="mt-1 text-xs font-medium text-error-500"
            >
                {{ form.errors.konversi_magang_note }}
            </p>
        </div>
    </div>
</template>

<script setup lang="ts">
import type { PeriodeItem } from '@/Composables/Penilaian/useKonversiMagangActions'

defineProps<{
    form: any
    periodes: PeriodeItem[]
}>()
</script>
