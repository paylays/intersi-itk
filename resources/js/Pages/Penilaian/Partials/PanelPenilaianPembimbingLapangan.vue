<script setup lang="ts">
import { computed } from 'vue'

const props = defineProps<{
    kpCaseId: number
    penilaian?: {
        id?: number
        nilai_laporan_kp?: number | null
        nilai_kinerja?: number | null
        nilai_akhir_pembimbing_lapangan?: number | null
    } | null
    pendaftaranSeminarHasilKp?: {
        id: number | null
        form_kp003_path?: string | null
    } | null
    isFinalized?: boolean
    viewMode?: string // 'mahasiswa' | 'koorpro' | 'pembimbing_lapangan'
}>()

const nilaiAkhirDisplay = computed(() => {
    if (
        props.penilaian?.nilai_laporan_kp === null ||
        props.penilaian?.nilai_laporan_kp === undefined ||
        props.penilaian?.nilai_kinerja === null ||
        props.penilaian?.nilai_kinerja === undefined
    ) {
        return '-'
    }

    if (props.penilaian?.nilai_akhir_pembimbing_lapangan !== undefined) {
        const val = props.penilaian.nilai_akhir_pembimbing_lapangan
        return val != null ? Number(val).toFixed(2) : '-'
    }

    const laporan = Number(props.penilaian.nilai_laporan_kp)
    const kinerja = Number(props.penilaian.nilai_kinerja)

    if (Number.isNaN(laporan) || Number.isNaN(kinerja)) {
        return '-'
    }

    return (laporan * 0.3 + kinerja * 0.7).toFixed(2)
})

const isFormKp003Available = computed(() => {
    return (
        props.viewMode === 'koorpro' &&
        !!props.pendaftaranSeminarHasilKp?.id &&
        !!props.pendaftaranSeminarHasilKp?.form_kp003_path
    )
})

const viewDocument = (id: number | null, type: string) => {
    if (id === null) return
    // @ts-ignore - route is global Ziggy helper
    window.open(
        route('pdf.pendaftaran.seminar.hasil.kp.view-file', {
            pendaftaranSeminarHasilKp: id,
            type,
        }),
        '_blank',
    )
}
</script>

<template>
    <div
        class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] shadow-sm overflow-hidden text-left"
    >
        <!-- Card Header -->
        <div
            class="px-5 py-4 border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-800/30 flex items-center justify-between"
        >
            <h4
                class="text-sm font-bold text-gray-800 dark:text-white flex items-center gap-2"
            >
                <v-icon
                    name="hi-solid-office-building"
                    class="text-warning-500"
                />
                Penilaian Pembimbing Lapangan
            </h4>

            <div v-if="isFormKp003Available">
                <button
                    @click="
                        viewDocument(
                            pendaftaranSeminarHasilKp!.id,
                            'form_kp003',
                        )
                    "
                    class="inline-flex items-center gap-1 text-xs font-medium text-error-500 hover:text-error-600 transition-colors"
                >
                    <v-icon name="bi-file-earmark-pdf-fill" scale="0.85" />
                    Form KP-003
                </button>
            </div>
            <div v-else>
                <button
                    class="inline-flex items-center gap-1 text-xs font-medium text-gray-300 dark:text-gray-600 cursor-not-allowed"
                >
                    <v-icon name="bi-file-earmark-pdf-fill" scale="0.9" />
                    Form KP-003
                </button>
            </div>
        </div>

        <!-- Card Body -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="border-b border-gray-100 dark:border-gray-800 bg-gray-50/30 dark:bg-gray-800/10"
                    >
                        <th
                            class="px-5 py-3 text-[10px] font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider text-center"
                        >
                            Laporan (30%)
                        </th>
                        <th
                            class="px-5 py-3 text-[10px] font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider text-center"
                        >
                            Kinerja (70%)
                        </th>
                        <th
                            class="px-5 py-3 text-[10px] font-semibold text-gray-800 dark:text-gray-200 uppercase tracking-wider text-center bg-warning-50/30 dark:bg-warning-500/5 font-bold"
                        >
                            Preview Nilai
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    <tr>
                        <td
                            class="px-5 py-4 text-sm font-medium text-gray-700 dark:text-gray-300 text-center"
                        >
                            {{ penilaian?.nilai_laporan_kp ?? '-' }}
                        </td>
                        <td
                            class="px-5 py-4 text-sm font-medium text-gray-700 dark:text-gray-300 text-center"
                        >
                            {{ penilaian?.nilai_kinerja ?? '-' }}
                        </td>
                        <td
                            class="px-5 py-4 text-base font-bold text-warning-600 dark:text-warning-400 text-center bg-warning-50/30 dark:bg-warning-500/5"
                        >
                            {{ nilaiAkhirDisplay }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
