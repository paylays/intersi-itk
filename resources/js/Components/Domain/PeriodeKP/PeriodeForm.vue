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
                    <v-icon name="hi-solid-calendar" scale="0.9" />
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
            <!-- Tahun Akademik -->
            <div class="mb-4">
                <label
                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5"
                >
                    Tahun Akademik
                </label>
                <input
                    v-model="form.tahun_akademik"
                    type="text"
                    placeholder="Contoh: 2024/2025"
                    class="w-full rounded-lg border-[1.5px] border-stroke bg-transparent py-2.5 px-4 text-sm text-gray-800 outline-none transition focus:border-brand-500 dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-brand-500"
                    :class="{
                        'border-error-500 focus:border-error-500 dark:border-error-500':
                            form.errors.tahun_akademik,
                    }"
                />
                <span
                    v-if="form.errors.tahun_akademik"
                    class="text-error-500 text-xs mt-1 block"
                >
                    {{ form.errors.tahun_akademik }}
                </span>
            </div>

            <!-- Semester -->
            <div class="mb-4">
                <label
                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5"
                >
                    Semester
                </label>
                <select
                    v-model="form.semester"
                    class="w-full rounded-lg border-[1.5px] border-stroke bg-transparent py-2.5 px-4 text-sm text-gray-800 outline-none transition focus:border-brand-500 dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-brand-500"
                    :class="{
                        'border-error-500 dark:border-error-500':
                            form.errors.semester,
                    }"
                >
                    <option value="" disabled>Pilih Semester</option>
                    <option value="ganjil">Ganjil</option>
                    <option value="genap">Genap</option>
                </select>
                <span
                    v-if="form.errors.semester"
                    class="text-error-500 text-xs mt-1 block"
                >
                    {{ form.errors.semester }}
                </span>
            </div>

            <!-- Status -->
            <div class="mb-2">
                <label
                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5"
                >
                    Status Periode
                </label>
                <select
                    v-model="form.status_periode"
                    class="w-full rounded-lg border-[1.5px] border-stroke bg-transparent py-2.5 px-4 text-sm text-gray-800 outline-none transition focus:border-brand-500 dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-brand-500"
                    :class="{
                        'border-error-500 dark:border-error-500':
                            form.errors.status_periode,
                    }"
                >
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Non-Aktif</option>
                </select>
                <span
                    v-if="form.errors.status_periode"
                    class="text-error-500 text-xs mt-1 block"
                >
                    {{ form.errors.status_periode }}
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
import Button from '@/Components/Common/Button.vue'

defineProps<{
    form: any
    modalTitle: string
}>()

defineEmits<{
    close: []
    save: []
}>()
</script>
