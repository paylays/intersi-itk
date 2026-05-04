<template>
    <div
        class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900/50 mt-4"
    >
        <div class="mb-4 flex items-center">
            <h4
                class="text-lg font-semibold text-gray-800 dark:text-gray-200 flex items-center"
            >
                <v-icon
                    name="hi-solid-document-text"
                    class="text-brand-500 mr-2"
                    scale="1.1"
                />
                Riwayat Pengajuan Laporan KP
            </h4>
        </div>

        <div class="overflow-x-auto max-w-full">
            <table class="w-full table-auto text-left">
                <thead>
                    <tr
                        class="bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-200"
                    >
                        <th
                            class="py-3 px-4 font-medium min-w-[100px] text-center"
                        >
                            Versi
                        </th>
                        <th
                            class="py-3 px-4 font-medium min-w-[150px] text-center"
                        >
                            Tanggal Upload
                        </th>
                        <th
                            class="py-3 px-4 font-medium min-w-[150px] text-center"
                        >
                            Status Dosen
                        </th>
                        <th
                            class="py-3 px-4 font-medium min-w-[150px] text-center"
                        >
                            Status Koorpro
                        </th>
                        <th
                            class="py-3 px-4 font-medium min-w-[150px] text-center"
                        >
                            Dokumen
                        </th>
                        <th
                            class="py-3 px-4 font-medium min-w-[150px] text-center"
                        >
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-if="hasLaporan()"
                        class="border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-800/50 text-center"
                    >
                        <td class="py-4 px-4 text-sm">
                            <strong class="text-gray-800 dark:text-gray-200"
                                >Laporan Final</strong
                            >
                        </td>
                        <td
                            class="py-4 px-4 text-sm text-gray-600 dark:text-gray-400"
                        >
                            {{ formatDateTime(laporan.created_at) }}
                        </td>
                        <td class="py-4 px-4 text-sm">
                            <Badge
                                :color="
                                    getDocApprovalVariant(laporan.status_dosen)
                                "
                                variant="light"
                                size="sm"
                            >
                                {{ getDocApprovalLabel(laporan.status_dosen) }}
                            </Badge>
                        </td>
                        <td class="py-4 px-4 text-sm">
                            <Badge
                                :color="
                                    getDocApprovalVariant(
                                        laporan.status_koorpro,
                                    )
                                "
                                variant="light"
                                size="sm"
                            >
                                {{
                                    getDocApprovalLabel(laporan.status_koorpro)
                                }}
                            </Badge>
                        </td>
                        <td class="py-4 px-4 text-sm">
                            <div class="flex flex-col items-center gap-2">
                                <a
                                    :href="
                                        route(
                                            'pdf.laporan.verify.view',
                                            laporan.id,
                                        )
                                    "
                                    target="_blank"
                                    class="flex items-center text-xs text-error-500 hover:text-error-600 dark:text-error-400 dark:hover:text-error-300 transition-colors"
                                >
                                    <v-icon
                                        name="bi-file-earmark-pdf-fill"
                                        class="mr-1.5"
                                        scale="0.9"
                                    />
                                    Laporan KP
                                </a>
                                <a
                                    :href="
                                        route(
                                            'pdf.laporan.verify.download',
                                            laporan.id,
                                        )
                                    "
                                    target="_blank"
                                    class="flex items-center text-xs text-error-500 hover:text-error-600 dark:text-error-400 dark:hover:text-error-300 transition-colors"
                                    title="Preview Lembar Pengesahan"
                                >
                                    <v-icon
                                        name="bi-file-earmark-pdf-fill"
                                        class="mr-1.5"
                                        scale="0.9"
                                    />
                                    L.Pengesahan
                                </a>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-sm">
                            <!-- ══ VIEW DOSEN ══ -->
                            <template v-if="role === 'dosen'">
                                <!-- Dosen belum setujui -->
                                <button
                                    v-if="laporan.status_dosen === 'pending'"
                                    class="flex mx-auto items-center justify-center rounded bg-success-500 text-white font-medium py-1.5 px-3 text-xs hover:bg-success-600 transition disabled:opacity-50"
                                    :disabled="
                                        processingId === laporan.id &&
                                        processingType === 'dosen'
                                    "
                                    @click="toggleVerificationDosen(laporan)"
                                >
                                    <v-icon
                                        v-if="
                                            processingId === laporan.id &&
                                            processingType === 'dosen'
                                        "
                                        name="fa-spinner"
                                        animation="spin"
                                        class="mr-1"
                                        scale="0.8"
                                    />
                                    <v-icon
                                        v-else
                                        name="hi-solid-check"
                                        class="mr-1"
                                        scale="0.8"
                                    />
                                    Setujui
                                </button>

                                <!-- Dosen sudah setujui, menunggu Koorpro -->
                                <span
                                    v-else-if="
                                        laporan.status_dosen === 'approved' &&
                                        laporan.status_koorpro === 'pending'
                                    "
                                    title="Menunggu Persetujuan Koorpro"
                                >
                                    <v-icon
                                        name="hi-solid-clock"
                                        class="text-warning-500"
                                        scale="1.2"
                                    />
                                </span>

                                <!-- Fully approved -->
                                <span
                                    v-else-if="
                                        laporan.status_koorpro === 'approved'
                                    "
                                    title="Persetujuan Selesai"
                                >
                                    <v-icon
                                        name="hi-solid-check-circle"
                                        class="text-success-500"
                                        scale="1.3"
                                    />
                                </span>
                            </template>

                            <!-- ══ VIEW KOORPRO ══ -->
                            <template v-else-if="role === 'koorpro'">
                                <!-- Menunggu dosen dulu -->
                                <span
                                    v-if="laporan.status_dosen === 'pending'"
                                    title="Menunggu Persetujuan Dosen"
                                >
                                    <v-icon
                                        name="hi-solid-clock"
                                        class="text-warning-500"
                                        scale="1.2"
                                    />
                                </span>

                                <!-- Dosen sudah setujui, giliran Koorpro -->
                                <button
                                    v-else-if="
                                        laporan.status_dosen === 'approved' &&
                                        laporan.status_koorpro === 'pending'
                                    "
                                    class="flex mx-auto items-center justify-center rounded bg-success-500 text-white font-medium py-1.5 px-3 text-xs hover:bg-success-600 transition disabled:opacity-50"
                                    :disabled="
                                        processingId === laporan.id &&
                                        processingType === 'koorpro'
                                    "
                                    @click="toggleVerificationKoorpro(laporan)"
                                >
                                    <v-icon
                                        v-if="
                                            processingId === laporan.id &&
                                            processingType === 'koorpro'
                                        "
                                        name="fa-spinner"
                                        animation="spin"
                                        class="mr-1"
                                        scale="0.8"
                                    />
                                    <v-icon
                                        v-else
                                        name="hi-solid-check"
                                        class="mr-1"
                                        scale="0.8"
                                    />
                                    Setujui
                                </button>

                                <!-- Fully approved -->
                                <span
                                    v-else-if="
                                        laporan.status_koorpro === 'approved'
                                    "
                                    title="Persetujuan Selesai"
                                >
                                    <v-icon
                                        name="hi-solid-check-circle"
                                        class="text-success-500"
                                        scale="1.3"
                                    />
                                </span>
                            </template>
                        </td>
                    </tr>
                    <tr v-if="!hasLaporan()">
                        <td
                            colspan="6"
                            class="text-center py-6 text-sm text-gray-500"
                        >
                            Belum ada laporan final yang diajukan.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import Badge from '@/Components/Common/Badge.vue'
import { useFormatDate } from '@/Composables/useFormatDate'
import {
    getDocApprovalVariant,
    getDocApprovalLabel,
} from '@/Composables/useStatusHelpers'

const { formatDateTime } = useFormatDate()

const props = defineProps({
    laporan: {
        type: [Object, Array],
        default: null,
    },
    // 'dosen' | 'koorpro' — menentukan aksi yang ditampilkan di kolom Aksi
    role: {
        type: String,
        default: 'dosen',
    },
})

const processingId = ref(null)
const processingType = ref(null)

const toggleVerificationDosen = laporanItem => {
    if (!confirm('Apakah Anda yakin ingin menyetujui Laporan Final ini?'))
        return

    processingId.value = laporanItem.id
    processingType.value = 'dosen'

    router.patch(
        route('kp.laporan.verify', laporanItem.id),
        { status: 'approved' },
        {
            preserveScroll: true,
            preserveState: true,
            onFinish: () => {
                processingId.value = null
                processingType.value = null
            },
        },
    )
}

const toggleVerificationKoorpro = laporanItem => {
    if (!confirm('Apakah Anda yakin ingin menyetujui Laporan Final ini?'))
        return

    processingId.value = laporanItem.id
    processingType.value = 'koorpro'

    router.patch(
        route('kp.laporan.verify', laporanItem.id),
        { status: 'approved' },
        {
            preserveScroll: true,
            preserveState: true,
            onFinish: () => {
                processingId.value = null
                processingType.value = null
            },
        },
    )
}

// Cek apakah laporan benar-benar ada dan bukan array/object kosong
const hasLaporan = () => {
    if (!props.laporan) return false
    if (Array.isArray(props.laporan) && props.laporan.length === 0) return false
    if (
        typeof props.laporan === 'object' &&
        !Array.isArray(props.laporan) &&
        Object.keys(props.laporan).length === 0
    )
        return false
    return true
}
</script>
