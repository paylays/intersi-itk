<template>
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Judul Panduan -->
            <div class="md:col-span-2 flex flex-col gap-2">
                <label
                    class="text-sm font-bold text-gray-700 dark:text-gray-400"
                >
                    Judul Panduan <span class="text-error-500">*</span>
                </label>
                <input
                    v-model="form.judul"
                    type="text"
                    placeholder="Masukkan judul panduan..."
                    class="dark:bg-dark-900 h-12 w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-sm text-gray-800 outline-none transition-all focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900/50 dark:text-white/90 dark:focus:border-brand-800"
                    :class="{
                        'border-error-500 focus:border-error-500 focus:ring-error-500/10':
                            form.errors.judul,
                    }"
                />
                <p
                    v-if="form.errors.judul"
                    class="mt-1 text-xs font-medium text-error-500"
                >
                    {{ form.errors.judul }}
                </p>
            </div>

            <!-- Status -->
            <div class="flex flex-col gap-2">
                <label
                    class="text-sm font-bold text-gray-700 dark:text-gray-400"
                >
                    Status <span class="text-error-500">*</span>
                </label>
                <div class="relative">
                    <select
                        v-model="form.status"
                        class="dark:bg-dark-900 h-12 w-full appearance-none rounded-xl border border-gray-200 bg-gray-50/50 bg-none px-4 py-3 pr-11 text-sm text-gray-800 outline-none transition-all focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900/50 dark:text-white/90 dark:focus:border-brand-800"
                        :class="{
                            'border-error-500 focus:border-error-500 focus:ring-error-500/10':
                                form.errors.status,
                        }"
                    >
                        <option value="" disabled>Pilih Status</option>
                        <option
                            v-for="status in statusOptions"
                            :key="status.value"
                            :value="status.value"
                        >
                            {{ status.label }}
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
                    v-if="form.errors.status"
                    class="mt-1 text-xs font-medium text-error-500"
                >
                    {{ form.errors.status }}
                </p>
            </div>
        </div>

        <!-- Lampiran -->
        <div class="flex flex-col gap-2">
            <label class="text-sm font-bold text-gray-700 dark:text-gray-400">
                File Lampiran (PDF, DOC, DOCX)
            </label>
            <div
                class="relative flex items-center justify-center w-full px-6 py-10 border-2 border-dashed rounded-2xl transition-all"
                :class="[
                    form.errors.file
                        ? 'border-error-300 bg-error-50/30'
                        : 'border-gray-200 bg-gray-50/30 hover:bg-gray-50 dark:border-gray-800 dark:bg-white/[0.02] dark:hover:bg-white/[0.04]',
                ]"
            >
                <input
                    type="file"
                    accept=".pdf,.doc,.docx"
                    @change="onFileChange"
                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                />
                <div class="text-center">
                    <div class="flex flex-col items-center">
                        <div
                            class="p-3 mb-4 rounded-full bg-white shadow-sm dark:bg-gray-800"
                        >
                            <svg
                                class="w-6 h-6 text-brand-500"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"
                                />
                            </svg>
                        </div>
                        <p
                            class="text-sm font-medium text-gray-700 dark:text-white/90"
                        >
                            Klik atau seret file ke sini untuk mengunggah
                        </p>
                        <p
                            class="mt-1 text-xs text-gray-500 dark:text-gray-400"
                        >
                            PDF, DOC, atau DOCX (Maks. 10MB)
                        </p>
                    </div>
                </div>
            </div>

            <!-- Current File Preview -->
            <div
                v-if="form.file_url"
                class="mt-4 overflow-hidden rounded-xl border border-gray-100 bg-white dark:border-gray-800 dark:bg-white/[0.03]"
            >
                <div class="flex items-center justify-between px-4 py-3">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex size-10 items-center justify-center rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/10"
                        >
                            <svg
                                class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                />
                            </svg>
                        </div>
                        <div>
                            <p
                                class="text-sm font-medium text-gray-800 dark:text-white/90"
                            >
                                Lampiran Saat Ini
                            </p>
                            <a
                                :href="form.file_url"
                                target="_blank"
                                class="text-xs text-brand-500 hover:text-brand-600 font-medium transition-colors"
                                >Lihat File</a
                            >
                        </div>
                    </div>
                </div>
            </div>

            <p
                v-if="form.errors.file"
                class="mt-1 text-xs font-medium text-error-500"
            >
                {{ form.errors.file }}
            </p>
            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400 italic">
                * Biarkan kosong jika tidak ingin mengganti file yang sudah ada.
            </p>
        </div>
    </div>
</template>

<script setup lang="ts">
const props = defineProps<{
    form: any
    statusOptions: Array<{ value: string; label: string }>
}>()

const onFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement
    props.form.file = target.files?.[0] ?? null
}
</script>
