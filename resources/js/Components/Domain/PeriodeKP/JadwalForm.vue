<template>
    <div
        class="relative w-full max-w-md bg-white rounded-3xl dark:bg-gray-900 shadow-2xl m-4"
    >
        <!-- Modal Header -->
        <div
            class="flex items-center justify-between px-6 py-5 border-b border-gray-100 dark:border-gray-800"
        >
            <div class="flex items-center gap-3">
                <div
                    class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 dark:bg-brand-500/10 text-brand-500"
                >
                    <v-icon name="hi-solid-clock" scale="0.9" />
                </div>
                <h4
                    class="text-base font-semibold text-gray-800 dark:text-white/90"
                >
                    {{ modalTitle }}
                </h4>
            </div>
            <button
                @click="$emit('close')"
                class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors"
            >
                <v-icon name="hi-solid-x" scale="0.9" />
            </button>
        </div>

        <!-- Modal Body -->
        <div class="px-6 py-5">
            <!-- Info banner -->
            <div
                class="mb-5 flex items-start gap-3 rounded-xl bg-brand-50 dark:bg-brand-500/10 p-3.5 text-brand-600 dark:text-brand-400"
            >
                <v-icon
                    name="hi-solid-information-circle"
                    class="mt-0.5 shrink-0"
                    scale="0.9"
                />
                <p class="text-xs leading-relaxed">
                    Atur tanggal buka dan tutup untuk mengaktifkan jadwal ini.
                    Pastikan status jadwal diset <strong>Aktif</strong> agar
                    terbuka di sistem.
                </p>
            </div>

            <!-- Tanggal Buka -->
            <div class="mb-4">
                <label
                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400"
                >
                    Tanggal Buka
                </label>
                <div class="relative">
                    <flat-pickr
                        v-model="form.tgl_buka"
                        :config="flatpickrConfig"
                        class="dark:bg-dark-900 h-11 w-full appearance-none rounded-lg border bg-transparent bg-none px-4 py-2.5 pl-4 pr-11 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                        :class="{
                            'border-error-500 dark:border-error-500':
                                form.errors.tgl_buka,
                            'border-gray-300 dark:border-gray-700':
                                !form.errors.tgl_buka,
                        }"
                        placeholder="Pilih tanggal buka"
                    />
                    <span
                        class="absolute text-gray-500 -translate-y-1/2 pointer-events-none right-3 top-1/2 dark:text-gray-400"
                    >
                        <svg
                            class="fill-current"
                            width="20"
                            height="20"
                            viewBox="0 0 20 20"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                fill-rule="evenodd"
                                clip-rule="evenodd"
                                d="M6.66659 1.5415C7.0808 1.5415 7.41658 1.87729 7.41658 2.2915V2.99984H12.5833V2.2915C12.5833 1.87729 12.919 1.5415 13.3333 1.5415C13.7475 1.5415 14.0833 1.87729 14.0833 2.2915V2.99984L15.4166 2.99984C16.5212 2.99984 17.4166 3.89527 17.4166 4.99984V7.49984V15.8332C17.4166 16.9377 16.5212 17.8332 15.4166 17.8332H4.58325C3.47868 17.8332 2.58325 16.9377 2.58325 15.8332V7.49984V4.99984C2.58325 3.89527 3.47868 2.99984 4.58325 2.99984L5.91659 2.99984V2.2915C5.91659 1.87729 6.25237 1.5415 6.66659 1.5415ZM6.66659 4.49984H4.58325C4.30711 4.49984 4.08325 4.7237 4.08325 4.99984V6.74984H15.9166V4.99984C15.9166 4.7237 15.6927 4.49984 15.4166 4.49984H13.3333H6.66659ZM15.9166 8.24984H4.08325V15.8332C4.08325 16.1093 4.30711 16.3332 4.58325 16.3332H15.4166C15.6927 16.3332 15.9166 16.1093 15.9166 15.8332V8.24984Z"
                                fill=""
                            />
                        </svg>
                    </span>
                </div>
                <span
                    v-if="form.errors.tgl_buka"
                    class="text-error-500 text-xs mt-1 block"
                >
                    {{ form.errors.tgl_buka }}
                </span>
            </div>

            <!-- Tanggal Tutup -->
            <div class="mb-4">
                <label
                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400"
                >
                    Tanggal Tutup
                </label>
                <div class="relative">
                    <flat-pickr
                        v-model="form.tgl_tutup"
                        :config="flatpickrConfig"
                        class="dark:bg-dark-900 h-11 w-full appearance-none rounded-lg border bg-transparent bg-none px-4 py-2.5 pl-4 pr-11 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                        :class="{
                            'border-error-500 dark:border-error-500':
                                form.errors.tgl_tutup,
                            'border-gray-300 dark:border-gray-700':
                                !form.errors.tgl_tutup,
                        }"
                        placeholder="Pilih tanggal tutup"
                    />
                    <span
                        class="absolute text-gray-500 -translate-y-1/2 pointer-events-none right-3 top-1/2 dark:text-gray-400"
                    >
                        <svg
                            class="fill-current"
                            width="20"
                            height="20"
                            viewBox="0 0 20 20"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                fill-rule="evenodd"
                                clip-rule="evenodd"
                                d="M6.66659 1.5415C7.0808 1.5415 7.41658 1.87729 7.41658 2.2915V2.99984H12.5833V2.2915C12.5833 1.87729 12.919 1.5415 13.3333 1.5415C13.7475 1.5415 14.0833 1.87729 14.0833 2.2915V2.99984L15.4166 2.99984C16.5212 2.99984 17.4166 3.89527 17.4166 4.99984V7.49984V15.8332C17.4166 16.9377 16.5212 17.8332 15.4166 17.8332H4.58325C3.47868 17.8332 2.58325 16.9377 2.58325 15.8332V7.49984V4.99984C2.58325 3.89527 3.47868 2.99984 4.58325 2.99984L5.91659 2.99984V2.2915C5.91659 1.87729 6.25237 1.5415 6.66659 1.5415ZM6.66659 4.49984H4.58325C4.30711 4.49984 4.08325 4.7237 4.08325 4.99984V6.74984H15.9166V4.99984C15.9166 4.7237 15.6927 4.49984 15.4166 4.49984H13.3333H6.66659ZM15.9166 8.24984H4.08325V15.8332C4.08325 16.1093 4.30711 16.3332 4.58325 16.3332H15.4166C15.6927 16.3332 15.9166 16.1093 15.9166 15.8332V8.24984Z"
                                fill=""
                            />
                        </svg>
                    </span>
                </div>
                <span
                    v-if="form.errors.tgl_tutup"
                    class="text-error-500 text-xs mt-1 block"
                >
                    {{ form.errors.tgl_tutup }}
                </span>
            </div>

            <!-- Status Jadwal -->
            <div class="mb-2">
                <label
                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5"
                >
                    Status Jadwal
                </label>
                <select
                    v-model="form.status_jadwal"
                    class="w-full rounded-lg border-[1.5px] border-stroke bg-transparent py-2.5 px-4 text-sm text-gray-800 outline-none transition focus:border-brand-500 dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-brand-500"
                    :class="{
                        'border-error-500 dark:border-error-500':
                            form.errors.status_jadwal,
                    }"
                >
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Non-Aktif</option>
                </select>
                <span
                    v-if="form.errors.status_jadwal"
                    class="text-error-500 text-xs mt-1 block"
                >
                    {{ form.errors.status_jadwal }}
                </span>
            </div>
        </div>

        <!-- Modal Footer -->
        <div
            class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-100 dark:border-gray-800"
        >
            <Button variant="outline" size="sm" @click="$emit('close')">
                Batal
            </Button>
            <Button
                variant="primary"
                size="sm"
                :disabled="form.processing"
                @click="$emit('save')"
            >
                <v-icon
                    v-if="form.processing"
                    name="fa-spinner"
                    animation="spin"
                    class="mr-1"
                />
                Simpan
            </Button>
        </div>
    </div>
</template>

<script setup lang="ts">
import flatPickr from 'vue-flatpickr-component'
import 'flatpickr/dist/flatpickr.css'
import Button from '@/Components/Common/Button.vue'

defineProps<{
    form: any
    modalTitle: string
    flatpickrConfig: Record<string, any>
}>()

defineEmits<{
    close: []
    save: []
}>()
</script>
