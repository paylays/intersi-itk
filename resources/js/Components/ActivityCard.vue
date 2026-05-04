<template>
    <div
        class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]"
    >
        <div class="mb-6 flex justify-between items-start">
            <div>
                <h3
                    class="text-lg font-semibold text-gray-800 dark:text-white/90"
                >
                    <slot name="title" :resolved-title="resolvedTitle">{{
                        resolvedTitle
                    }}</slot>
                </h3>
                <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    <slot name="subtitle"></slot>
                </div>
            </div>
            <div class="relative h-fit">
                <slot name="action"></slot>
            </div>
        </div>
        <div class="relative">
            <!-- Timeline line -->
            <div
                class="absolute top-6 bottom-10 left-5 w-px bg-gray-200 dark:bg-gray-800"
                v-if="displayedActivities && displayedActivities.length > 0"
            ></div>

            <template
                v-if="displayedActivities && displayedActivities.length > 0"
            >
                <div
                    v-for="activity in displayedActivities"
                    :key="activity.id"
                    class="relative mb-6 flex"
                >
                    <!-- Timeline Badge/Icon -->
                    <div class="z-10 flex-shrink-0">
                        <div
                            class="size-10 rounded-full flex items-center justify-center text-white font-bold ring-4 ring-white dark:ring-gray-800"
                            :class="
                                activity.status_color === 'success'
                                    ? 'bg-success-500'
                                    : activity.status_color === 'danger'
                                      ? 'bg-error-500'
                                      : activity.status_color === 'warning'
                                        ? 'bg-warning-500'
                                        : 'bg-brand-500'
                            "
                        >
                            {{
                                activity.actor_name
                                    ? activity.actor_name
                                          .charAt(0)
                                          .toUpperCase()
                                    : 'U'
                            }}
                        </div>
                    </div>

                    <!-- Timeline Content -->
                    <div class="ml-4 flex-grow">
                        <!-- Header (Name & Action) -->
                        <div class="flex flex-col mb-1">
                            <h3
                                class="text-theme-sm font-semibold text-gray-800 dark:text-white/90"
                            >
                                {{ activity.actor_name }}
                            </h3>
                            <span
                                class="text-theme-sm font-normal text-gray-500 dark:text-gray-400"
                            >
                                {{ activity.description }}
                            </span>
                        </div>

                        <!-- Documents (if any) -->
                        <div
                            class="mt-2 flex flex-wrap gap-2"
                            v-if="
                                (showDocumentLinks(activity) &&
                                    props.fileViewUrl &&
                                    activity.metadata?.surat_id) ||
                                (showSeminarDocumentLinks(activity) &&
                                    props.fileViewUrl)
                            "
                        >
                            <template v-if="showDocumentLinks(activity)">
                                <a
                                    v-if="activity.metadata?.has_transkrip"
                                    :href="
                                        props.fileViewUrl(
                                            'transkrip',
                                            activity.metadata.surat_id,
                                        )
                                    "
                                    target="_blank"
                                    class="text-theme-xs font-medium text-error-500 hover:text-error-600 dark:text-error-400 dark:hover:text-error-300 flex items-center gap-1 bg-error-50 dark:bg-error-500/10 px-1 py-1 rounded-md"
                                >
                                    <svg
                                        class="w-3.5 h-3.5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                                        ></path></svg
                                    >Transkrip
                                </a>
                                <a
                                    v-if="activity.metadata?.has_proposal"
                                    :href="
                                        props.fileViewUrl(
                                            'proposal',
                                            activity.metadata.surat_id,
                                        )
                                    "
                                    target="_blank"
                                    class="text-theme-xs font-medium text-error-500 hover:text-error-600 dark:text-error-400 dark:hover:text-error-300 flex items-center gap-1 bg-error-50 dark:bg-error-500/10 px-1 py-1 rounded-md"
                                >
                                    <svg
                                        class="w-3.5 h-3.5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                                        ></path></svg
                                    >Proposal
                                </a>
                                <a
                                    v-if="activity.metadata?.has_form"
                                    :href="
                                        props.fileViewUrl(
                                            'form_kp001',
                                            activity.metadata.surat_id,
                                        )
                                    "
                                    target="_blank"
                                    class="text-theme-xs font-medium text-error-500 hover:text-error-600 dark:text-error-400 dark:hover:text-error-300 flex items-center gap-1 bg-error-50 dark:bg-error-500/10 px-1 py-1 rounded-md"
                                >
                                    <svg
                                        class="w-3.5 h-3.5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                                        ></path></svg
                                    >Form KP-001
                                </a>
                                <a
                                    v-if="activity.metadata?.has_screenshot"
                                    :href="
                                        props.fileViewUrl(
                                            'screenshot',
                                            activity.metadata.surat_id,
                                        )
                                    "
                                    target="_blank"
                                    class="text-theme-xs font-medium text-error-500 hover:text-error-600 dark:text-error-400 dark:hover:text-error-300 flex items-center gap-1 bg-error-50 dark:bg-error-500/10 px-1 py-1 rounded-md"
                                >
                                    <svg
                                        class="w-3.5 h-3.5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                        ></path></svg
                                    >Bukti Mitra
                                </a>
                            </template>
                            <template v-if="showSeminarDocumentLinks(activity)">
                                <a
                                    v-if="activity.metadata?.has_laporan"
                                    :href="
                                        props.fileViewUrl(
                                            'laporan',
                                            activity.metadata?.pendaftaran_id,
                                        )
                                    "
                                    target="_blank"
                                    class="text-theme-xs font-medium text-error-500 hover:text-error-600 dark:text-error-400 dark:hover:text-error-300 flex items-center gap-1 bg-error-50 dark:bg-error-500/10 px-1 py-1 rounded-md"
                                >
                                    <svg
                                        class="w-3.5 h-3.5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                                        ></path></svg
                                    >Laporan KP
                                </a>
                                <a
                                    v-if="activity.metadata?.has_form_kp002"
                                    :href="
                                        props.fileViewUrl(
                                            'form_kp002',
                                            activity.metadata?.pendaftaran_id,
                                        )
                                    "
                                    target="_blank"
                                    class="text-theme-xs font-medium text-error-500 hover:text-error-600 dark:text-error-400 dark:hover:text-error-300 flex items-center gap-1 bg-error-50 dark:bg-error-500/10 px-1 py-1 rounded-md"
                                >
                                    <svg
                                        class="w-3.5 h-3.5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                                        ></path></svg
                                    >Form KP-002
                                </a>
                                <a
                                    v-if="activity.metadata?.has_form_kp003"
                                    :href="
                                        props.fileViewUrl(
                                            'form_kp003',
                                            activity.metadata?.pendaftaran_id,
                                        )
                                    "
                                    target="_blank"
                                    class="text-theme-xs font-medium text-error-500 hover:text-error-600 dark:text-error-400 dark:hover:text-error-300 flex items-center gap-1 bg-error-50 dark:bg-error-500/10 px-1 py-1 rounded-md"
                                >
                                    <svg
                                        class="w-3.5 h-3.5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                                        ></path></svg
                                    >Form KP-003
                                </a>
                                <a
                                    v-if="activity.metadata?.has_form_kp004"
                                    :href="
                                        props.fileViewUrl(
                                            'form_kp004',
                                            activity.metadata?.pendaftaran_id,
                                        )
                                    "
                                    target="_blank"
                                    class="text-theme-xs font-medium text-error-500 hover:text-error-600 dark:text-error-400 dark:hover:text-error-300 flex items-center gap-1 bg-error-50 dark:bg-error-500/10 px-1 py-1 rounded-md"
                                >
                                    <svg
                                        class="w-3.5 h-3.5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                                        ></path></svg
                                    >Form KP-004
                                </a>
                                <a
                                    v-if="activity.metadata?.has_form_kp007"
                                    :href="
                                        props.fileViewUrl(
                                            'form_kp007',
                                            activity.metadata?.pendaftaran_id,
                                        )
                                    "
                                    target="_blank"
                                    class="text-theme-xs font-medium text-error-500 hover:text-error-600 dark:text-error-400 dark:hover:text-error-300 flex items-center gap-1 bg-error-50 dark:bg-error-500/10 px-1 py-1 rounded-md"
                                >
                                    <svg
                                        class="w-3.5 h-3.5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                                        ></path></svg
                                    >Form KP-007
                                </a>
                                <a
                                    v-if="
                                        activity.metadata?.has_surat_publikasi
                                    "
                                    :href="
                                        props.fileViewUrl(
                                            'surat_publikasi',
                                            activity.metadata?.pendaftaran_id,
                                        )
                                    "
                                    target="_blank"
                                    class="text-theme-xs font-medium text-error-500 hover:text-error-600 dark:text-error-400 dark:hover:text-error-300 flex items-center gap-1 bg-error-50 dark:bg-error-500/10 px-1 py-1 rounded-md"
                                >
                                    <svg
                                        class="w-3.5 h-3.5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                                        ></path></svg
                                    >Surat Publikasi
                                </a>
                                <a
                                    v-if="
                                        activity.metadata
                                            ?.has_surat_orisinalitas
                                    "
                                    :href="
                                        props.fileViewUrl(
                                            'surat_orisinalitas',
                                            activity.metadata?.pendaftaran_id,
                                        )
                                    "
                                    target="_blank"
                                    class="text-theme-xs font-medium text-error-500 hover:text-error-600 dark:text-error-400 dark:hover:text-error-300 flex items-center gap-1 bg-error-50 dark:bg-error-500/10 px-1 py-1 rounded-md"
                                >
                                    <svg
                                        class="w-3.5 h-3.5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                                        ></path></svg
                                    >Surat Orisinalitas
                                </a>
                                <a
                                    v-if="activity.metadata?.has_surat_selesai"
                                    :href="
                                        props.fileViewUrl(
                                            'surat_selesai',
                                            activity.metadata?.pendaftaran_id,
                                        )
                                    "
                                    target="_blank"
                                    class="text-theme-xs font-medium text-error-500 hover:text-error-600 dark:text-error-400 dark:hover:text-error-300 flex items-center gap-1 bg-error-50 dark:bg-error-500/10 px-1 py-1 rounded-md"
                                >
                                    <svg
                                        class="w-3.5 h-3.5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                                        ></path></svg
                                    >Surat Selesai KP
                                </a>
                                <a
                                    v-if="
                                        activity.metadata
                                            ?.has_sertifikat_selesai
                                    "
                                    :href="
                                        props.fileViewUrl(
                                            'sertifikat_selesai',
                                            activity.metadata?.pendaftaran_id,
                                        )
                                    "
                                    target="_blank"
                                    class="text-theme-xs font-medium text-error-500 hover:text-error-600 dark:text-error-400 dark:hover:text-error-300 flex items-center gap-1 bg-error-50 dark:bg-error-500/10 px-1 py-1 rounded-md"
                                >
                                    <svg
                                        class="w-3.5 h-3.5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                                        ></path></svg
                                    >Sertifikat Selesai KP
                                </a>
                            </template>
                        </div>

                        <!-- Extra Metadata -->
                        <div
                            v-if="
                                isSuratPermohonan(activity) ||
                                isPendaftaranSeminarHasil(activity)
                            "
                            class="mt-2 text-theme-xs text-gray-500 dark:text-gray-400 flex items-center gap-2"
                        >
                            <span class="flex items-center gap-1">
                                <svg
                                    class="w-3.5 h-3.5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                                    ></path>
                                </svg>
                                {{ activity.metadata?.mitra || '-' }}
                            </span>
                            <span>•</span>
                            <span
                                ><span
                                    class="font-medium text-gray-700 dark:text-white/80"
                                    >{{
                                        statusLabel(activity.metadata?.status)
                                    }}</span
                                ></span
                            >
                        </div>

                        <!-- Time -->
                        <p
                            class="text-theme-xs mt-2 text-gray-400 dark:text-gray-500 flex items-center gap-1"
                        >
                            <svg
                                class="w-3.5 h-3.5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                ></path>
                            </svg>
                            {{ activity.formatted_date }} •
                            {{ activity.formatted_time }} WITA
                        </p>
                    </div>
                </div>
            </template>
            <div
                v-else
                class="flex flex-col items-center justify-center py-8 text-center"
            >
                <svg
                    class="w-12 h-12 text-gray-300 dark:text-gray-700 mb-3"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.5"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                    ></path>
                </svg>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Belum ada riwayat aktivitas
                </p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, defineProps } from 'vue'

const props = defineProps({
    activities: {
        type: Array,
        required: false,
        default: () => [],
    },
    mode: {
        type: [String, Array],
        default: 'all',
        validator: value => {
            const validModes = [
                'pendaftaran-kp',
                'penentuan-pembimbing',
                'verifikasi-proposal',
                'surat-permohonan-kp',
                'surat-pengantar-kp',
                'pendaftaran-seminar-hasil-kp',
                'verifikasi-laporan',
                'all',
            ]
            if (Array.isArray(value)) {
                return value.every(v => validModes.includes(v))
            }
            // Check if string contains multiple values
            return value
                .split(',')
                .map(v => v.trim())
                .every(v => validModes.includes(v))
        },
    },
    title: {
        type: String,
        default: '',
    },
    fileViewUrl: {
        type: Function,
        default: null,
    },
})

const resolvedTitle = computed(() => {
    if (props.title) return props.title

    if (props.mode === 'pendaftaran-kp') {
        return 'Riwayat Pendaftaran KP'
    }

    if (props.mode === 'penentuan-pembimbing') {
        return 'Riwayat Penentuan Pembimbing'
    }

    if (props.mode === 'verifikasi-proposal') {
        return 'Riwayat Verifikasi Proposal'
    }

    if (props.mode === 'surat-permohonan-kp') {
        return 'Riwayat Pengajuan Surat'
    }

    if (props.mode === 'surat-pengantar-kp') {
        return 'Riwayat Pengajuan Surat'
    }

    if (props.mode === 'verifikasi-laporan') {
        return 'Riwayat Verifikasi Laporan'
    }

    if (props.mode === 'pendaftaran-seminar-hasil-kp') {
        return 'Riwayat Pendaftaran Seminar Hasil KP'
    }

    return 'Aktivitas Terkini'
})

const statusLabel = status => {
    if (!status) return '-'

    return String(status).replaceAll('_', ' ').toUpperCase()
}

const isPendaftaranKp = a => a?.activity_type === 'pendaftaran_kp'

const isPenentuanPembimbing = a => a?.activity_type === 'penentuan_pembimbing'

const isVerifikasiProposal = a => a?.activity_type === 'verifikasi_proposal'

const isSuratPermohonan = a =>
    a?.activity_type === 'pengajuan_surat_permohonan_kp'

const isSuratPengantar = a =>
    a?.activity_type === 'pengajuan_surat_pengantar_kp'

const isVerifikasiLaporan = a => a?.activity_type === 'verifikasi_laporan'

const isPendaftaranSeminarHasil = a =>
    a?.activity_type === 'pendaftaran_seminar_hasil_kp'

const isModeMatch = a => {
    const currentMode = props.mode
    if (currentMode === 'all') return true

    // Convert mode to an array for easy checking
    const modes = Array.isArray(currentMode)
        ? currentMode
        : currentMode.split(',').map(m => m.trim())

    if (modes.includes('pendaftaran-kp') && isPendaftaranKp(a)) return true
    if (modes.includes('penentuan-pembimbing') && isPenentuanPembimbing(a))
        return true
    if (modes.includes('verifikasi-proposal') && isVerifikasiProposal(a))
        return true
    if (modes.includes('surat-permohonan-kp') && isSuratPermohonan(a))
        return true
    if (modes.includes('surat-pengantar-kp') && isSuratPengantar(a)) return true
    if (modes.includes('verifikasi-laporan') && isVerifikasiLaporan(a))
        return true
    if (
        modes.includes('pendaftaran-seminar-hasil-kp') &&
        isPendaftaranSeminarHasil(a)
    )
        return true

    return false
}

const displayedActivities = computed(() =>
    (props.activities || []).filter(activity => isModeMatch(activity)),
)

const showDocumentLinks = a =>
    isSuratPermohonan(a) &&
    (a.action === 'created' || a.action === 'resubmitted')

const showSeminarDocumentLinks = a =>
    isPendaftaranSeminarHasil(a) &&
    (a.action === 'created' ||
        a.action === 'resubmitted' ||
        a.action === 'updated')
</script>
