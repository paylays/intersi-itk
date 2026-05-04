<template>
    <div class="space-y-6">
        <!-- Baris 1: Nama & Email -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="flex flex-col gap-2">
                <label
                    class="text-sm font-bold text-gray-700 dark:text-gray-400"
                >
                    Nama Lengkap <span class="text-error-500">*</span>
                </label>
                <input
                    v-model="form.name"
                    type="text"
                    placeholder="Nama lengkap dosen..."
                    class="dark:bg-dark-900 h-12 w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-sm text-gray-800 outline-none transition-all focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900/50 dark:text-white/90 dark:focus:border-brand-800"
                    :class="{
                        'border-error-500 focus:border-error-500 focus:ring-error-500/10':
                            form.errors.name,
                    }"
                />
                <p
                    v-if="form.errors.name"
                    class="mt-1 text-xs font-medium text-error-500"
                >
                    {{ form.errors.name }}
                </p>
            </div>
            <div class="flex flex-col gap-2">
                <label
                    class="text-sm font-bold text-gray-700 dark:text-gray-400"
                >
                    Email <span class="text-error-500">*</span>
                </label>
                <input
                    v-model="form.email"
                    type="email"
                    placeholder="email@example.com"
                    class="dark:bg-dark-900 h-12 w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-sm text-gray-800 outline-none transition-all focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900/50 dark:text-white/90 dark:focus:border-brand-800"
                    :class="{
                        'border-error-500 focus:border-error-500 focus:ring-error-500/10':
                            form.errors.email,
                    }"
                />
                <p
                    v-if="form.errors.email"
                    class="mt-1 text-xs font-medium text-error-500"
                >
                    {{ form.errors.email }}
                </p>
            </div>
        </div>

        <!-- Baris 2: NIP & Jabatan -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="flex flex-col gap-2">
                <label
                    class="text-sm font-bold text-gray-700 dark:text-gray-400"
                >
                    NIP / NUPTK / ID Karyawan
                </label>
                <input
                    v-model="form.nip"
                    type="text"
                    placeholder="Masukkan NIP / NUPTK / ID..."
                    class="dark:bg-dark-900 h-12 w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-sm text-gray-800 outline-none transition-all focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900/50 dark:text-white/90 dark:focus:border-brand-800"
                    :class="{
                        'border-error-500 focus:border-error-500 focus:ring-error-500/10':
                            form.errors.nip,
                    }"
                />
                <p class="text-xs text-gray-400 italic">
                    *Dosen internal: NIP ITK | Eksternal: NUPTK/ID
                </p>
                <p
                    v-if="form.errors.nip"
                    class="text-xs font-medium text-error-500"
                >
                    {{ form.errors.nip }}
                </p>
            </div>
            <div class="flex flex-col gap-2">
                <label
                    class="text-sm font-bold text-gray-700 dark:text-gray-400"
                >
                    Jabatan Akademik
                </label>
                <div class="relative">
                    <select
                        v-model="form.jabatan_akademik"
                        class="dark:bg-dark-900 h-12 w-full appearance-none rounded-xl border border-gray-200 bg-gray-50/50 bg-none px-4 py-3 pr-11 text-sm text-gray-800 outline-none transition-all focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900/50 dark:text-white/90 dark:focus:border-brand-800"
                        :class="{
                            'border-error-500 focus:border-error-500 focus:ring-error-500/10':
                                form.errors.jabatan_akademik,
                        }"
                    >
                        <option value="">Pilih Jabatan Akademik</option>
                        <option value="Asisten Ahli">Asisten Ahli</option>
                        <option value="Lektor">Lektor</option>
                        <option value="Lektor Kepala">Lektor Kepala</option>
                        <option value="Profesor">Profesor</option>
                        <option value="Guru Besar">Guru Besar</option>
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
                    v-if="form.errors.jabatan_akademik"
                    class="mt-1 text-xs font-medium text-error-500"
                >
                    {{ form.errors.jabatan_akademik }}
                </p>
            </div>
        </div>

        <!-- Info Alert -->
        <div
            class="rounded-xl border border-brand-100 bg-brand-50/60 px-4 py-3 dark:border-brand-500/20 dark:bg-brand-500/10"
        >
            <p
                class="text-sm font-semibold text-brand-700 dark:text-brand-300 mb-1"
            >
                Info Pengisian
            </p>
            <ul
                class="list-disc list-inside text-xs text-brand-600 dark:text-brand-400 space-y-0.5"
            >
                <li>
                    <strong>Dosen Internal ITK:</strong> Pilih Program Studi +
                    isi NIP ITK
                </li>
                <li>
                    <strong>Dosen Eksternal:</strong> Isi Asal Instansi +
                    NIP/NUPTK/ID Karyawan
                </li>
            </ul>
        </div>

        <!-- Baris 3: Prodi & Instansi -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="flex flex-col gap-2">
                <label
                    class="text-sm font-bold text-gray-700 dark:text-gray-400"
                >
                    Program Studi (Internal)
                </label>
                <div class="relative">
                    <select
                        v-model="form.prodi"
                        class="dark:bg-dark-900 h-12 w-full appearance-none rounded-xl border border-gray-200 bg-gray-50/50 bg-none px-4 py-3 pr-11 text-sm text-gray-800 outline-none transition-all focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900/50 dark:text-white/90 dark:focus:border-brand-800"
                        :class="{
                            'border-error-500 focus:border-error-500 focus:ring-error-500/10':
                                form.errors.prodi,
                        }"
                    >
                        <option value="">Pilih Program Studi</option>
                        <option value="Teknik Elektro">Teknik Elektro</option>
                        <option value="Sistem Informasi">
                            Sistem Informasi
                        </option>
                        <option value="Informatika">Informatika</option>
                        <option value="Bisnis Digital">Bisnis Digital</option>
                        <option value="Fisika">Fisika</option>
                        <option value="Matematika">Matematika</option>
                        <option value="Statistika">Statistika</option>
                        <option value="Ilmu Aktuaria">Ilmu Aktuaria</option>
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
                    v-if="form.errors.prodi"
                    class="mt-1 text-xs font-medium text-error-500"
                >
                    {{ form.errors.prodi }}
                </p>
            </div>
            <div class="flex flex-col gap-2">
                <label
                    class="text-sm font-bold text-gray-700 dark:text-gray-400"
                >
                    Asal Instansi (Eksternal)
                </label>
                <input
                    v-model="form.asal_instansi"
                    type="text"
                    placeholder="Contoh: Universitas Indonesia..."
                    class="dark:bg-dark-900 h-12 w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-sm text-gray-800 outline-none transition-all focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900/50 dark:text-white/90 dark:focus:border-brand-800"
                    :class="{
                        'border-error-500 focus:border-error-500 focus:ring-error-500/10':
                            form.errors.asal_instansi,
                    }"
                />
                <p
                    v-if="form.errors.asal_instansi"
                    class="mt-1 text-xs font-medium text-error-500"
                >
                    {{ form.errors.asal_instansi }}
                </p>
            </div>
        </div>

        <!-- Role Tambahan (MultipleSelect) -->
        <div class="flex flex-col gap-2">
            <label class="text-sm font-bold text-gray-700 dark:text-gray-400">
                Role Tambahan
                <span class="text-gray-400 font-normal text-xs ml-1"
                    >(Opsional)</span
                >
            </label>
            <MultipleSelect
                v-model="form.roles"
                :options="roleOptions"
                class="w-full"
            />
            <p class="text-xs text-gray-400 italic">
                * Role "Dosen" sudah diberikan secara otomatis.
            </p>
            <p
                v-if="form.errors.roles"
                class="mt-1 text-xs font-medium text-error-500"
            >
                {{ form.errors.roles }}
            </p>
        </div>
    </div>
</template>

<script setup lang="ts">
import MultipleSelect from '@/Components/Common/MultipleSelect.vue'

defineProps<{
    form: any
}>()

const roleOptions = [
    { value: 'tendik', label: 'Tendik' },
    { value: 'koorpro', label: 'Koordinator Prodi' },
]
</script>
