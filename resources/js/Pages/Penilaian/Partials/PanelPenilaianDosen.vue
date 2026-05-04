<script setup lang="ts">
import { computed } from 'vue'
import Badge from '@/Components/Common/Badge.vue'

const props = defineProps<{
    kpCaseId?: number
    penilaian?: {
        id?: number
        nilai_laporan_kp?: number | null
        nilai_poster?: number | null
        nilai_presentasi?: number | null
        nilai_akhir?: number | null
        nilai_akhir_dosen?: number | null
    } | null
    isFinalized?: boolean
    viewMode?: string // 'mahasiswa' | 'koorpro' | 'pembimbing_lapangan'
}>()

const nilaiAkhirDisplay = computed(() => {
    if (
        props.penilaian?.nilai_laporan_kp == null ||
        props.penilaian?.nilai_poster == null ||
        props.penilaian?.nilai_presentasi == null
    ) {
        return '-'
    }

    // Gunakan nilai akhir dari prop jika ada (nilai_akhir atau nilai_akhir_dosen)
    const val = props.penilaian.nilai_akhir ?? props.penilaian.nilai_akhir_dosen
    if (val != null) {
        return Number(val).toFixed(2)
    }

    const laporan = Number(props.penilaian.nilai_laporan_kp)
    const poster = Number(props.penilaian.nilai_poster)
    const presentasi = Number(props.penilaian.nilai_presentasi)

    if (
        Number.isNaN(laporan) ||
        Number.isNaN(poster) ||
        Number.isNaN(presentasi)
    ) {
        return '-'
    }

    return (laporan * 0.7 + poster * 0.15 + presentasi * 0.15).toFixed(2)
})

const statusLabel = computed(() => {
    if (props.isFinalized) return 'Final'
    if (props.penilaian?.id) return 'Telah Dinilai'
    return 'Belum Dinilai'
})

const statusColor = computed(() => {
    if (props.isFinalized) return 'info'
    if (props.penilaian?.id) return 'success'
    return 'warning'
})

const isFormKp005Available = computed(() => {
    return (
        props.viewMode === 'koorpro' &&
        !!props.kpCaseId &&
        !!props.penilaian?.id
    )
})

const viewDocument = (id: number) => {
    // @ts-ignore - route is global Ziggy helper
    window.open(
        route('pdf.view.form-kp005', {
            kpCase: id,
        }),
        '_blank',
    )
}
</script>

<template>
    <div
        class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] shadow-sm overflow-hidden"
    >
        <!-- Card Header -->
        <div
            class="px-5 py-4 border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-800/30 flex items-center justify-between"
        >
            <h4
                class="text-sm font-bold text-gray-800 dark:text-white flex items-center gap-2"
            >
                <v-icon name="hi-pencil-alt" class="text-brand-500" />
                Penilaian Dosen Pembimbing
            </h4>
            <div class="flex items-center gap-3">
                <!-- Form KP-005 -->
                <div v-if="isFormKp005Available">
                    <button
                        @click="viewDocument(kpCaseId!)"
                        class="inline-flex items-center gap-1 text-xs font-medium text-error-500 hover:text-error-600 transition-colors"
                        title="Download Form KP-005"
                    >
                        <v-icon name="bi-file-earmark-pdf-fill" scale="0.85" />
                        Form KP-005
                    </button>
                </div>
                <div v-else>
                    <button
                        class="inline-flex items-center gap-1 text-xs font-medium text-gray-300 dark:text-gray-600 cursor-not-allowed"
                        title="Tersedia setelah Dosen Pembimbing selesai melakukan penilaian"
                    >
                        <v-icon name="bi-file-earmark-pdf-fill" scale="0.9" />
                        Form KP-005
                    </button>
                </div>

                <Badge :color="statusColor" variant="light" size="sm">
                    {{ statusLabel }}
                </Badge>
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
                            Laporan (70%)
                        </th>
                        <th
                            class="px-5 py-3 text-[10px] font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider text-center"
                        >
                            Poster (15%)
                        </th>
                        <th
                            class="px-5 py-3 text-[10px] font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider text-center"
                        >
                            Presentasi (15%)
                        </th>
                        <th
                            class="px-5 py-3 text-[10px] font-semibold text-gray-800 dark:text-gray-200 uppercase tracking-wider text-center bg-brand-50/30 dark:bg-brand-500/5 font-bold"
                        >
                            Nilai Akhir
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
                            {{ penilaian?.nilai_poster ?? '-' }}
                        </td>
                        <td
                            class="px-5 py-4 text-sm font-medium text-gray-700 dark:text-gray-300 text-center"
                        >
                            {{ penilaian?.nilai_presentasi ?? '-' }}
                        </td>
                        <td
                            class="px-5 py-4 text-base font-bold text-brand-600 dark:text-brand-400 text-center bg-brand-50/30 dark:bg-brand-500/5"
                        >
                            {{ nilaiAkhirDisplay }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
