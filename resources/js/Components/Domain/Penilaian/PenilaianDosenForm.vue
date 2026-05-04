<script setup lang="ts">
import { computed } from 'vue'

const props = defineProps<{
    form: any
}>()

const penilaianPreview = computed(() => {
    if (
        props.form.nilai_laporan_kp === '' ||
        props.form.nilai_poster === '' ||
        props.form.nilai_presentasi === ''
    ) {
        return '-'
    }

    const laporan = Number(props.form.nilai_laporan_kp)
    const poster = Number(props.form.nilai_poster)
    const presentasi = Number(props.form.nilai_presentasi)

    if (
        Number.isNaN(laporan) ||
        Number.isNaN(poster) ||
        Number.isNaN(presentasi)
    ) {
        return '-'
    }

    return (laporan * 0.7 + poster * 0.15 + presentasi * 0.15).toFixed(2)
})
</script>

<template>
    <div class="space-y-5">
        <!-- Nilai Laporan -->
        <div>
            <label
                class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400"
            >
                Nilai Laporan KP (70%)
            </label>
            <input
                v-model="form.nilai_laporan_kp"
                placeholder="0 - 100"
                class="w-full rounded-lg border-[1.5px] border-stroke bg-transparent py-2.5 px-4 text-gray-800 outline-none transition focus:border-brand-500 active:border-brand-500 disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-brand-500"
                :class="{
                    'border-error-500 focus:border-error-500':
                        form.errors.nilai_laporan_kp,
                }"
            />
            <p
                v-if="form.errors.nilai_laporan_kp"
                class="mt-1 text-xs text-error-500"
            >
                {{ form.errors.nilai_laporan_kp }}
            </p>
        </div>

        <!-- Nilai Poster -->
        <div>
            <label
                class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400"
            >
                Nilai Poster (15%)
            </label>
            <input
                v-model="form.nilai_poster"
                placeholder="0 - 100"
                class="w-full rounded-lg border-[1.5px] border-stroke bg-transparent py-2.5 px-4 text-gray-800 outline-none transition focus:border-brand-500 active:border-brand-500 disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-brand-500"
                :class="{
                    'border-error-500 focus:border-error-500':
                        form.errors.nilai_poster,
                }"
            />
            <p
                v-if="form.errors.nilai_poster"
                class="mt-1 text-xs text-error-500"
            >
                {{ form.errors.nilai_poster }}
            </p>
        </div>

        <!-- Nilai Presentasi -->
        <div>
            <label
                class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400"
            >
                Nilai Presentasi (15%)
            </label>
            <input
                v-model="form.nilai_presentasi"
                placeholder="0 - 100"
                class="w-full rounded-lg border-[1.5px] border-stroke bg-transparent py-2.5 px-4 text-gray-800 outline-none transition focus:border-brand-500 active:border-brand-500 disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-brand-500"
                :class="{
                    'border-error-500 focus:border-error-500':
                        form.errors.nilai_presentasi,
                }"
            />
            <p
                v-if="form.errors.nilai_presentasi"
                class="mt-1 text-xs text-error-500"
            >
                {{ form.errors.nilai_presentasi }}
            </p>
        </div>

        <!-- Preview Grade -->
        <div
            class="mt-6 rounded-xl bg-gray-50 p-4 dark:bg-white/[0.03] border border-gray-100 dark:border-gray-800"
        >
            <div class="flex items-center justify-between">
                <span
                    class="text-sm font-medium text-gray-600 dark:text-gray-400"
                    >Preview Nilai Akhir:</span
                >
                <span class="text-lg font-bold text-brand-500">{{
                    penilaianPreview
                }}</span>
            </div>
        </div>
    </div>
</template>
