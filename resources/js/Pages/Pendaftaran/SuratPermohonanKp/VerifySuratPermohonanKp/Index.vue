<template>
    <Head title="Verifikasi Surat Permohonan KP" />

    <AuthenticatedLayout :title="'Verifikasi Surat Permohonan KP'">
        <PageBreadcrumb pageTitle="Verifikasi Surat Permohonan KP" />

        <!-- === SUMMARY STATS CARDS === -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-4 mb-6">
            <!-- Total -->
            <div
                class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]"
            >
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Total Permohonan
                        </p>
                        <h4
                            class="mt-1 text-2xl font-bold text-gray-800 dark:text-white"
                        >
                            {{ summaryStats.total }}
                        </h4>
                    </div>
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/10"
                    >
                        <v-icon name="hi-solid-document-text" size="24" />
                    </div>
                </div>
                <div class="mt-3 flex items-center gap-1 text-xs">
                    <span class="text-gray-400">{{
                        summaryStats.periode_label
                    }}</span>
                </div>
            </div>

            <!-- Menunggu -->
            <div
                class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]"
            >
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Menunggu
                        </p>
                        <h4
                            class="mt-1 text-2xl font-bold text-gray-800 dark:text-white"
                        >
                            {{ summaryStats.menunggu }}
                        </h4>
                    </div>
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-warning-50 text-warning-500 dark:bg-warning-500/10"
                    >
                        <v-icon name="la-hourglass-solid" size="24" />
                    </div>
                </div>
                <div class="mt-3 flex items-center gap-1 text-xs">
                    <span class="text-warning-500 font-medium">Verifikasi</span>
                </div>
            </div>

            <!-- Diterima -->
            <div
                class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]"
            >
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Diterima
                        </p>
                        <h4
                            class="mt-1 text-2xl font-bold text-gray-800 dark:text-white"
                        >
                            {{ summaryStats.diterima }}
                        </h4>
                    </div>
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-success-50 text-success-500 dark:bg-success-500/10"
                    >
                        <v-icon name="hi-solid-check-circle" size="24" />
                    </div>
                </div>
                <div class="mt-3 flex items-center gap-1 text-xs">
                    <span class="text-success-500 font-medium"
                        >Terverifikasi</span
                    >
                </div>
            </div>

            <!-- Ditolak -->
            <div
                class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]"
            >
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Ditolak
                        </p>
                        <h4
                            class="mt-1 text-2xl font-bold text-gray-800 dark:text-white"
                        >
                            {{ summaryStats.ditolak }}
                        </h4>
                    </div>
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-error-50 text-error-500 dark:bg-error-500/10"
                    >
                        <v-icon name="hi-solid-x" size="24" />
                    </div>
                </div>
                <div class="mt-3 flex items-center gap-1 text-xs">
                    <span class="text-error-500 font-medium">Verifikasi</span>
                </div>
            </div>
        </div>

        <!-- === ROW 1: TABEL SURAT PERMOHONAN KP === -->
        <div class="space-y-6">
            <ComponentCard title="Tabel Surat Permohonan" class="w-full">
                <!-- === FILTERS & SEARCH === -->
                <div
                    class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between"
                >
                    <div class="flex flex-wrap items-center flex-1 gap-4">
                        <!-- Search -->
                        <div class="relative w-full max-w-xs">
                            <span
                                class="absolute -translate-y-1/2 left-3 top-1/2 text-gray-400"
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
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                                    />
                                </svg>
                            </span>
                            <input
                                v-model="filterParams.search"
                                type="text"
                                placeholder="Cari Mhs, NIM, Mitra..."
                                class="w-full py-2.5 pl-10 pr-4 text-sm bg-white border border-gray-200 rounded-lg dark:bg-gray-800 dark:border-gray-700 focus:ring-2 focus:ring-brand-500/10 focus:border-brand-500 transition-all dark:text-white"
                            />
                        </div>

                        <!-- Period Filter -->
                        <div class="relative z-30">
                            <DefaultDropdown
                                :label="selectedPeriodeLabel"
                                :items="periodeOptions"
                                @select="handlePeriodeSelect"
                            />
                        </div>

                        <!-- Status Filter -->
                        <div class="relative z-20">
                            <DefaultDropdown
                                :label="selectedStatusLabel"
                                :items="statusOptions"
                                @select="handleStatusSelect"
                            />
                        </div>

                        <!-- Reset -->
                        <button
                            v-if="
                                filterParams.search ||
                                filterParams.status ||
                                filterParams.tahun_akademik ||
                                filterParams.semester
                            "
                            @click="resetFilters"
                            class="inline-flex items-center gap-1.5 text-sm font-medium text-error-500 hover:text-error-600 transition-colors ml-2"
                            title="Bersihkan semua filter"
                        >
                            <v-icon name="hi-refresh" scale="0.8" />
                            Reset
                        </button>
                    </div>
                </div>

                <!-- === TABEL SURAT PERMOHONAN KP === -->
                <div class="overflow-hidden">
                    <div class="max-w-full overflow-x-auto custom-scrollbar">
                        <table class="min-w-full">
                            <thead>
                                <tr
                                    class="border-b border-gray-100 dark:border-gray-700"
                                >
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider min-w-[30px]"
                                    >
                                        #
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider min-w-[230px]"
                                    >
                                        Periode KP
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider min-w-[200px]"
                                    >
                                        Mahasiswa
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider min-w-[200px]"
                                    >
                                        Mitra
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider min-w-[120px]"
                                    >
                                        Berkas Pengajuan
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider min-w-[120px]"
                                    >
                                        Status Berkas
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center min-w-[120px]"
                                    >
                                        Aksi
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center min-w-[120px]"
                                    >
                                        Surat Terbit
                                    </th>
                                </tr>
                            </thead>
                            <tbody
                                class="divide-y divide-gray-100 dark:divide-gray-800"
                            >
                                <tr
                                    v-for="(
                                        item, index
                                    ) in suratPermohonanList.data"
                                    :key="item.id"
                                    class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors"
                                >
                                    <td
                                        class="px-6 py-4 text-sm whitespace-nowrap text-gray-600 dark:text-gray-400"
                                    >
                                        {{
                                            (suratPermohonanList.from || 1) +
                                            index
                                        }}
                                    </td>
                                    <td
                                        class="px-6 py-4 text-sm whitespace-nowrap"
                                    >
                                        <div class="flex flex-col">
                                            <div class="flex items-center">
                                                <v-icon
                                                    v-if="
                                                        isPeriodeActive(
                                                            item.kp_case
                                                                ?.periode,
                                                        )
                                                    "
                                                    name="hi-solid-cube"
                                                    class="text-success-500 mr-2 text-[10px]"
                                                    title="Periode Aktif"
                                                />
                                                <span
                                                    class="font-medium text-gray-800 dark:text-gray-200"
                                                >
                                                    {{
                                                        formatPeriodeLabel(
                                                            item.kp_case
                                                                ?.periode,
                                                        )
                                                    }}
                                                </span>
                                            </div>
                                            <span
                                                class="text-xs text-gray-500 mt-1 max-w-[150px]"
                                            >
                                                {{
                                                    formatPeriodeKp(
                                                        item.kp_case,
                                                    )
                                                }}
                                            </span>
                                        </div>
                                    </td>
                                    <td
                                        class="px-6 py-4 text-sm whitespace-nowrap"
                                    >
                                        <div class="flex flex-col">
                                            <span
                                                class="font-medium text-gray-800 dark:text-gray-200"
                                            >
                                                {{
                                                    item.kp_case?.mahasiswa
                                                        ?.nama
                                                }}
                                            </span>
                                            <span
                                                class="text-xs text-gray-500 mt-0.5"
                                            >
                                                {{
                                                    item.kp_case?.mahasiswa?.nim
                                                }}
                                            </span>
                                        </div>
                                    </td>
                                    <td
                                        class="px-6 py-4 text-sm whitespace-nowrap"
                                    >
                                        <div class="flex flex-col gap-1">
                                            <span
                                                class="font-medium text-gray-800 dark:text-gray-200"
                                            >
                                                {{
                                                    item.pengajuan_mitra_kp
                                                        ?.nama_mitra
                                                }}
                                            </span>
                                            <span
                                                class="text-xs text-gray-500 max-w-[200px] truncate"
                                            >
                                                {{
                                                    item.pengajuan_mitra_kp
                                                        ?.alamat_mitra
                                                }}
                                            </span>
                                        </div>
                                    </td>
                                    <td
                                        class="px-6 py-4 text-sm whitespace-nowrap"
                                    >
                                        <div class="flex flex-col gap-2">
                                            <!-- Proposal -->
                                            <button
                                                v-if="item.proposal_kp_path"
                                                @click="
                                                    viewFile(
                                                        item.id,
                                                        'proposal',
                                                    )
                                                "
                                                class="text-error-500 flex items-center gap-1.5 hover:underline text-xs text-left"
                                            >
                                                <v-icon
                                                    name="bi-file-earmark-pdf-fill"
                                                    scale="0.8"
                                                />
                                                <span>Proposal Kp</span>
                                            </button>

                                            <!-- Transkrip -->
                                            <button
                                                v-if="item.transkrip_nilai_path"
                                                @click="
                                                    viewFile(
                                                        item.id,
                                                        'transkrip',
                                                    )
                                                "
                                                class="text-error-500 flex items-center gap-1.5 hover:underline text-xs text-left"
                                            >
                                                <v-icon
                                                    name="bi-file-earmark-pdf-fill"
                                                    scale="0.8"
                                                />
                                                <span>Transkrip Nilai</span>
                                            </button>

                                            <!-- Form KP-001 -->
                                            <button
                                                v-if="item.form_kp001_path"
                                                @click="
                                                    viewFile(
                                                        item.id,
                                                        'form_kp001',
                                                    )
                                                "
                                                class="text-error-500 flex items-center gap-1.5 hover:underline text-xs text-left"
                                            >
                                                <v-icon
                                                    name="bi-file-earmark-pdf-fill"
                                                    scale="0.8"
                                                />
                                                <span>Form KP-001</span>
                                            </button>

                                            <!-- Screenshot -->
                                            <button
                                                v-if="
                                                    item.screenshot_persetujuan_mitra_path
                                                "
                                                @click="
                                                    viewFile(
                                                        item.id,
                                                        'screenshot',
                                                    )
                                                "
                                                class="text-error-500 flex items-center gap-1.5 hover:underline text-xs text-left"
                                            >
                                                <v-icon
                                                    name="bi-file-earmark-pdf-fill"
                                                    scale="0.8"
                                                />
                                                <span>Persetujuan Mitra</span>
                                            </button>

                                            <!-- Surat Pengunduran Diri (Jika ada) -->
                                            <button
                                                v-if="
                                                    item.surat_pengunduran_diri
                                                "
                                                @click="
                                                    viewFile(
                                                        item.id,
                                                        'surat_pengunduran_diri',
                                                    )
                                                "
                                                class="text-error-500 flex items-center gap-1.5 hover:underline text-xs text-left"
                                            >
                                                <v-icon
                                                    name="bi-file-earmark-pdf-fill"
                                                    scale="0.8"
                                                />
                                                <span>Pengunduran Diri</span>
                                            </button>
                                        </div>
                                    </td>
                                    <td
                                        class="px-6 py-4 text-sm whitespace-nowrap text-center"
                                    >
                                        <Badge
                                            :color="
                                                getSuratVariant(item.status)
                                            "
                                            variant="light"
                                            size="sm"
                                        >
                                            {{ getSuratLabel(item.status) }}
                                        </Badge>
                                        <div
                                            v-if="
                                                item.is_pengantar_requested &&
                                                !item.surat_pengantar_kp_path
                                            "
                                            class="mt-2"
                                        >
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-blue-light-100 text-blue-light-700 dark:bg-blue-light-900/30 dark:text-blue-light-300 ring-1 ring-inset ring-blue-light-500/20 animate-pulse"
                                            >
                                                Minta S.Pengantar
                                            </span>
                                        </div>
                                        <div
                                            v-if="
                                                item.status === 'DITOLAK' &&
                                                item.catatan_penolakan
                                            "
                                            class="text-error-500 mt-1.5 text-xs max-w-[180px]"
                                        >
                                            <strong>Note:</strong>
                                            {{ item.catatan_penolakan }}
                                        </div>
                                    </td>
                                    <td
                                        class="px-6 py-4 text-sm text-center whitespace-nowrap"
                                    >
                                        <!-- ACTIONS -->
                                        <div
                                            class="flex flex-wrap justify-center gap-1"
                                        >
                                            <!-- Tombol Terima -->
                                            <button
                                                v-if="
                                                    item.status ===
                                                    'MENUNGGU_VERIFIKASI'
                                                "
                                                @click="
                                                    openVerificationModal(
                                                        item,
                                                        'DITERIMA',
                                                    )
                                                "
                                                class="p-1 text-gray-400 transition-colors rounded-lg hover:text-success-500"
                                                title="Terima"
                                            >
                                                <v-icon
                                                    name="hi-solid-check-circle"
                                                    scale="0.8"
                                                />
                                            </button>

                                            <!-- Tombol Tolak -->
                                            <button
                                                v-if="
                                                    item.status ===
                                                    'MENUNGGU_VERIFIKASI'
                                                "
                                                @click="
                                                    openVerificationModal(
                                                        item,
                                                        'DITOLAK',
                                                    )
                                                "
                                                class="p-1 text-gray-400 transition-colors rounded-lg hover:text-warning-500"
                                                title="Tolak"
                                            >
                                                <v-icon
                                                    name="hi-solid-x"
                                                    scale="0.8"
                                                />
                                            </button>

                                            <!-- Generate Surat Permohonan KP PDF -->
                                            <button
                                                v-if="
                                                    item.status === 'DITERIMA'
                                                "
                                                @click="
                                                    openGeneratePermohonanModal(
                                                        item,
                                                    )
                                                "
                                                class="p-1 text-xs text-orange-500 transition-colors rounded-lg hover:bg-orange-50 dark:hover:bg-orange-500/10"
                                                title="Update Nomor / Generate PDF Surat Permohonan KP"
                                            >
                                                <v-icon
                                                    name="bi-file-earmark-pdf"
                                                    class="mr-1"
                                                    scale="0.8"
                                                />
                                                S.Permohonan
                                            </button>

                                            <!-- Generate Surat Pengantar KP PDF -->
                                            <button
                                                v-if="
                                                    item.status ===
                                                        'DITERIMA' ||
                                                    item.is_pengantar_requested
                                                "
                                                @click="
                                                    openGeneratePengantarModal(
                                                        item,
                                                    )
                                                "
                                                class="p-1 text-xs text-blue-light-500 transition-colors rounded-lg hover:bg-blue-light-50 dark:hover:bg-blue-light-500/10"
                                                :class="{
                                                    'bg-blue-light-50 dark:bg-blue-light-500/5 ring-1 ring-blue-light-200 dark:ring-blue-light-800':
                                                        item.is_pengantar_requested &&
                                                        !item.surat_pengantar_kp_path,
                                                }"
                                                title="Update Nomor / Generate PDF Surat Pengantar KP"
                                            >
                                                <v-icon
                                                    name="bi-file-earmark-pdf"
                                                    class="mr-1"
                                                    scale="0.8"
                                                />
                                                S.Pengantar
                                            </button>

                                            <!-- Tombol Lihat Riwayat -->
                                            <button
                                                @click="
                                                    loadActivities(
                                                        selectedKpCaseId ===
                                                            item.kp_case_id
                                                            ? null
                                                            : item.kp_case_id,
                                                    )
                                                "
                                                class="p-1 transition-colors rounded-lg hover:text-brand-500"
                                                :class="[
                                                    selectedKpCaseId ===
                                                    item.kp_case_id
                                                        ? 'bg-gray-100 text-brand-500 dark:bg-gray-700'
                                                        : 'text-gray-400',
                                                ]"
                                                :title="
                                                    selectedKpCaseId ===
                                                    item.kp_case_id
                                                        ? 'Tutup Riwayat'
                                                        : 'Lihat Riwayat'
                                                "
                                            >
                                                <v-icon
                                                    :name="
                                                        selectedKpCaseId ===
                                                        item.kp_case_id
                                                            ? 'hi-solid-eye-off'
                                                            : 'hi-solid-eye'
                                                    "
                                                    scale="0.8"
                                                />
                                            </button>
                                        </div>
                                    </td>
                                    <td
                                        class="px-6 py-4 text-sm text-center whitespace-nowrap"
                                    >
                                        <div class="flex flex-col gap-2">
                                            <!-- Download PDF Surat Permohonan (Terbit) -->
                                            <button
                                                v-if="
                                                    item.surat_permohonan_kp_path
                                                "
                                                @click="
                                                    viewFile(
                                                        item.id,
                                                        'surat_permohonan',
                                                    )
                                                "
                                                class="text-orange-500 flex items-center gap-1.5 hover:underline text-xs text-left w-full"
                                            >
                                                <v-icon
                                                    name="bi-file-earmark-pdf-fill"
                                                    scale="0.8"
                                                />
                                                <span>Surat Permohonan</span>
                                            </button>

                                            <!-- Download PDF Surat Pengantar (Terbit) -->
                                            <button
                                                v-if="
                                                    item.surat_pengantar_kp_path
                                                "
                                                @click="
                                                    viewFile(
                                                        item.id,
                                                        'surat_pengantar',
                                                    )
                                                "
                                                class="text-blue-light-500 flex items-center gap-1.5 hover:underline text-xs text-left w-full"
                                            >
                                                <v-icon
                                                    name="bi-file-earmark-pdf-fill"
                                                    scale="0.8"
                                                />
                                                <span>Surat Pengantar</span>
                                            </button>

                                            <span
                                                v-if="
                                                    !item.surat_permohonan_kp_path &&
                                                    !item.surat_pengantar_kp_path
                                                "
                                                class="text-xs text-gray-400 italic"
                                            >
                                                Belum terbit
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                                <tr
                                    v-if="suratPermohonanList.data.length === 0"
                                >
                                    <td
                                        colspan="8"
                                        class="py-8 text-center text-sm text-gray-500"
                                    >
                                        Tidak ada data surat permohonan.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div
                    class="flex justify-end mt-6"
                    v-if="suratPermohonanList.data.length > 0"
                >
                    <PaginationWithText
                        :total-pages="suratPermohonanList.last_page ?? 0"
                        :initial-page="suratPermohonanList.current_page ?? 1"
                        @page-change="handlePageChange"
                    />
                </div>
            </ComponentCard>
        </div>

        <!-- === ROW 2: RIWAYAT AKTIVITAS === -->
        <div class="mt-6" v-if="kpActivity">
            <ActivityCard
                :activities="kpActivity"
                mode="surat-permohonan-kp, surat-pengantar-kp"
                :fileViewUrl="fileViewUrl"
            >
                <template #title="{ resolvedTitle }">
                    {{ resolvedTitle }}
                    <template v-if="selectedKpCaseId">
                        -
                        <span class="text-blue-light-500">
                            {{
                                suratPermohonanList.data.find(
                                    (item: any) =>
                                        item.kp_case_id === selectedKpCaseId,
                                )?.kp_case?.mahasiswa?.nama || '-'
                            }}</span
                        >
                    </template>
                </template>
                <template #action>
                    <button
                        @click="loadActivities(null)"
                        class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300"
                        title="Tutup Riwayat"
                    >
                        <v-icon name="hi-solid-x" />
                    </button>
                </template>
            </ActivityCard>
        </div>

        <!-- MODAL VERIFIKASI -->
        <Modal
            v-if="isVerifyModalOpen"
            @close="isVerifyModalOpen = false"
            :fullScreenBackdrop="true"
        >
            <template #body>
                <div
                    class="relative w-full max-w-md bg-white rounded-3xl dark:bg-gray-900 overflow-hidden shadow-2xl m-4 p-8"
                >
                    <div class="text-center">
                        <div v-if="verificationStatus === 'DITERIMA'">
                            <div class="flex justify-center mb-6">
                                <div
                                    class="flex items-center justify-center bg-success-50 dark:bg-success-500/15 text-success-500 rounded-full size-20"
                                >
                                    <v-icon
                                        name="hi-solid-check-circle"
                                        scale="2"
                                    />
                                </div>
                            </div>
                            <h4
                                class="mb-2 text-2xl font-bold text-gray-800 dark:text-white/90"
                            >
                                Konfirmasi Penerimaan
                            </h4>
                            <p
                                class="text-sm leading-6 text-gray-500 dark:text-gray-400 mb-6"
                            >
                                Apakah Anda yakin ingin menerima permohonan ini?
                            </p>
                        </div>
                        <div v-else>
                            <div class="flex justify-center mb-6">
                                <div
                                    class="flex items-center justify-center bg-warning-50 dark:bg-warning-500/15 text-warning-500 rounded-full size-20"
                                >
                                    <v-icon name="hi-solid-x" scale="2" />
                                </div>
                            </div>
                            <h4
                                class="mb-2 text-2xl font-bold text-gray-800 dark:text-white/90"
                            >
                                Konfirmasi Penolakan
                            </h4>
                            <p
                                class="text-sm leading-6 text-gray-500 dark:text-gray-400 mb-4"
                            >
                                Apakah Anda yakin ingin menolak permohonan ini?
                            </p>

                            <div class="text-left w-full mt-4">
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1"
                                >
                                    Alasan Penolakan (Wajib diisi)
                                </label>
                                <input
                                    v-model="verificationNote"
                                    type="text"
                                    placeholder="Masukkan alasan penolakan..."
                                    class="w-full rounded-lg border-[1.5px] border-stroke bg-transparent py-2.5 px-4 shadow-sm text-gray-800 outline-none transition focus:border-brand-500 active:border-brand-500 disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-brand-500"
                                    :class="{
                                        'border-error-500 focus:border-error-500 dark:border-error-500 dark:focus:border-error-500':
                                            form.errors.catatan_penolakan,
                                    }"
                                />
                                <span
                                    v-if="form.errors.catatan_penolakan"
                                    class="text-error-500 text-xs mt-1 block"
                                >
                                    {{ form.errors.catatan_penolakan }}
                                </span>
                            </div>
                        </div>

                        <div
                            class="flex items-center justify-center w-full gap-3 mt-8"
                        >
                            <Button
                                variant="outline"
                                type="button"
                                @click="isVerifyModalOpen = false"
                            >
                                Batal
                            </Button>
                            <Button
                                variant="primary"
                                :class="
                                    verificationStatus === 'DITERIMA'
                                        ? ''
                                        : '!bg-warning-500 hover:!bg-warning-600 border-none'
                                "
                                :disabled="form.processing"
                                @click="submitVerification"
                            >
                                <v-icon
                                    v-if="form.processing"
                                    name="fa-spinner"
                                    animation="spin"
                                    class="mr-1"
                                />
                                {{
                                    verificationStatus === 'DITERIMA'
                                        ? 'Ya, Terima'
                                        : 'Ya, Tolak'
                                }}
                            </Button>
                        </div>
                    </div>
                </div>
            </template>
        </Modal>

        <!-- MODAL GENERATE PDF SURAT PERMOHONAN KP -->
        <Modal
            v-if="isGeneratePermohonanModalOpen"
            @close="isGeneratePermohonanModalOpen = false"
            :fullScreenBackdrop="true"
        >
            <template #body>
                <div
                    class="relative w-full max-w-md bg-white rounded-3xl dark:bg-gray-900 overflow-hidden shadow-2xl m-4 p-8"
                >
                    <div class="mb-6 flex items-start justify-between">
                        <div>
                            <h4
                                class="text-2xl font-bold text-gray-800 dark:text-white/90"
                            >
                                Generate PDF Surat Permohonan KP
                            </h4>
                            <p
                                class="mt-1 text-sm text-gray-500 dark:text-gray-400"
                            >
                                Atur dokumen surat permohonan untuk mahasiswa.
                            </p>
                        </div>
                        <button
                            @click="isGeneratePermohonanModalOpen = false"
                            class="flex size-8 items-center justify-center rounded-full bg-gray-50 text-gray-400 transition-colors dark:bg-gray-800 dark:text-gray-500 dark:hover:text-gray-400"
                        >
                            <v-icon name="hi-solid-x" />
                        </button>
                    </div>

                    <div class="p-1">
                        <p
                            class="mb-4 text-sm text-gray-600 dark:text-gray-400"
                            v-if="selectedItem"
                        >
                            Membuat surat permohonan untuk
                            <strong class="text-gray-800 dark:text-gray-200">{{
                                selectedItem?.kp_case?.mahasiswa?.nama
                            }}</strong>
                            ke mitra
                            <strong class="text-gray-800 dark:text-gray-200">{{
                                selectedItem?.nama_mitra
                            }}</strong
                            >.
                        </p>

                        <div class="w-full mb-6 relative">
                            <label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1"
                            >
                                Nomor Surat (Opsional)
                            </label>
                            <input
                                v-model="generateForm.nomor_surat"
                                type="text"
                                placeholder="Contoh: 123/UN.12.3/PP/2023"
                                class="w-full rounded-lg border-[1.5px] border-stroke bg-transparent py-2.5 px-4 shadow-sm text-gray-800 outline-none transition focus:border-brand-500 active:border-brand-500 disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-brand-500"
                                :class="{
                                    'border-error-500 focus:border-error-500 dark:border-error-500 dark:focus:border-error-500':
                                        generateForm.errors.nomor_surat,
                                }"
                            />
                            <span
                                v-if="generateForm.errors.nomor_surat"
                                class="text-error-500 text-xs mt-1 block"
                            >
                                {{ generateForm.errors.nomor_surat }}
                            </span>
                            <p class="text-xs text-gray-500 mt-2">
                                <v-icon
                                    name="hi-solid-information-circle"
                                    class="mr-1"
                                />
                                Biarkan kosong jika belum ada. Dokumen akan
                                di-generate tanpa nomor.
                            </p>
                        </div>

                        <div
                            class="rounded-xl border border-warning-200 bg-warning-50 p-4 text-sm text-warning-800 dark:border-warning-800 dark:bg-warning-900/30 dark:text-warning-300"
                        >
                            <p class="font-medium">
                                Catatan: Ini adalah surat yang ditujukan untuk
                                memohon mahasiswa diterima KP di Instansi/Mitra
                                terkait.
                            </p>
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100 dark:border-gray-800 mt-6"
                    >
                        <button
                            @click="isGeneratePermohonanModalOpen = false"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 transition shadow-sm"
                        >
                            Tutup
                        </button>
                        <Button
                            variant="primary"
                            :disabled="generateForm.processing"
                            @click="submitGenerate"
                        >
                            <v-icon
                                v-if="generateForm.processing"
                                name="fa-spinner"
                                animation="spin"
                                class="mr-1"
                            />
                            Generate Surat Permohonan KP
                        </Button>
                    </div>
                </div>
            </template>
        </Modal>

        <!-- MODAL GENERATE PDF SURAT PENGANTAR KP -->
        <Modal
            v-if="isGeneratePengantarModalOpen"
            @close="isGeneratePengantarModalOpen = false"
            :fullScreenBackdrop="true"
        >
            <template #body>
                <div
                    class="relative w-full max-w-md bg-white rounded-3xl dark:bg-gray-900 overflow-hidden shadow-2xl m-4 p-8"
                >
                    <div class="mb-6 flex items-start justify-between">
                        <div>
                            <h4
                                class="text-2xl font-bold text-gray-800 dark:text-white/90"
                            >
                                Generate PDF Surat Pengantar Instansi
                            </h4>
                            <p
                                class="mt-1 text-sm text-gray-500 dark:text-gray-400"
                            >
                                Atur dokumen surat pengantar instansi mahasiswa.
                            </p>
                        </div>
                        <button
                            @click="isGeneratePengantarModalOpen = false"
                            class="flex size-8 items-center justify-center rounded-full bg-gray-50 text-gray-400 transition-colors dark:bg-gray-800 dark:text-gray-500 dark:hover:text-gray-400"
                        >
                            <v-icon name="hi-solid-x" />
                        </button>
                    </div>

                    <div class="p-1">
                        <p
                            class="mb-4 text-sm text-gray-600 dark:text-gray-400"
                            v-if="selectedItem"
                        >
                            Membuat surat pengantar instansi untuk
                            <strong class="text-gray-800 dark:text-gray-200">{{
                                selectedItem?.kp_case?.mahasiswa?.nama
                            }}</strong>
                            ke mitra
                            <strong class="text-gray-800 dark:text-gray-200">{{
                                selectedItem?.nama_mitra
                            }}</strong
                            >.
                        </p>

                        <div class="w-full mb-6 relative">
                            <label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1"
                            >
                                Nomor Surat (Opsional)
                            </label>
                            <input
                                v-model="
                                    generatePengantarForm.nomor_surat_pengantar
                                "
                                type="text"
                                placeholder="Contoh: 123/UN.12.3/PP/2023"
                                class="w-full rounded-lg border-[1.5px] border-stroke bg-transparent py-2.5 px-4 shadow-sm text-gray-800 outline-none transition focus:border-brand-500 active:border-brand-500 disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-brand-500"
                                :class="{
                                    'border-error-500 focus:border-error-500 dark:border-error-500 dark:focus:border-error-500':
                                        generatePengantarForm.errors
                                            .nomor_surat_pengantar,
                                }"
                            />
                            <span
                                v-if="
                                    generatePengantarForm.errors
                                        .nomor_surat_pengantar
                                "
                                class="text-error-500 text-xs mt-1 block"
                            >
                                {{
                                    generatePengantarForm.errors
                                        .nomor_surat_pengantar
                                }}
                            </span>
                            <p class="text-xs text-gray-500 mt-2">
                                <v-icon
                                    name="hi-solid-information-circle"
                                    class="mr-1"
                                />
                                Biarkan kosong jika belum ada. Dokumen akan
                                di-generate tanpa nomor.
                            </p>
                        </div>

                        <div
                            class="rounded-xl border border-info-200 bg-info-50 p-4 text-sm text-info-800 dark:border-info-800 dark:bg-info-900/30 dark:text-info-300"
                        >
                            <p class="font-medium">
                                Catatan: Ini adalah surat PENGANTAR yang
                                biasanya dibutuhkan mahasiswa untuk diserahkan
                                ke instansi (pengantar dari kampus ke mitra
                                proyek/instansi terkait).
                            </p>
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100 dark:border-gray-800 mt-6"
                    >
                        <button
                            @click="isGeneratePengantarModalOpen = false"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 transition shadow-sm"
                        >
                            Tutup
                        </button>
                        <Button
                            variant="primary"
                            class="!bg-info-500 hover:!bg-info-600 border-none"
                            :disabled="generatePengantarForm.processing"
                            @click="submitGeneratePengantar"
                        >
                            <v-icon
                                v-if="generatePengantarForm.processing"
                                name="fa-spinner"
                                animation="spin"
                                class="mr-1"
                            />
                            Generate Surat Pengantar KP
                        </Button>
                    </div>
                </div>
            </template>
        </Modal>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { Head } from '@inertiajs/vue3'

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageBreadcrumb from '@/Components/Common/PageBreadcrumb.vue'
import ComponentCard from '@/Components/ComponentCard.vue'
import Modal from '@/Components/Common/Modal.vue'
import Badge from '@/Components/Common/Badge.vue'
import ActivityCard from '@/Components/ActivityCard.vue'
import Button from '@/Components/Common/Button.vue'
import DefaultDropdown from '@/Components/Common/DefaultDropdown.vue'
import PaginationWithText from '@/Components/PaginationWithText.vue'

import { useVerifySuratPermohonanKpActions } from '@/Composables/Pendaftaran/useVerifySuratPermohonanKpActions'
import { getSuratVariant, getSuratLabel } from '@/Composables/useStatusHelpers'

import type { KpActivity } from '@/types'

const props = defineProps<{
    suratPermohonanList: {
        data: Array<any>
        links: Array<any>
        from?: number
        to?: number
        total?: number
        current_page?: number
        last_page?: number
    }
    filters?: {
        search?: string
        status?: string
        tahun_akademik?: string
        semester?: string
    }
    periodes?: Array<{ id: number; tahun_akademik: string; semester: string }>
    summaryStats: {
        periode_label: string
        total: number
        menunggu: number
        diterima: number
        ditolak: number
    }
    kpActivity?: KpActivity[]
    selectedKpCaseId?: number | null
}>()

const {
    form,
    generateForm,
    generatePengantarForm,
    selectedItem,
    verificationStatus,
    verificationNote,
    isVerifyModalOpen,
    isGeneratePermohonanModalOpen,
    isGeneratePengantarModalOpen,
    filterParams,
    openVerificationModal,
    submitVerification,
    openGeneratePermohonanModal,
    submitGenerate,
    openGeneratePengantarModal,
    submitGeneratePengantar,
    handleStatusSelect,
    handlePeriodeSelect,
    handlePageChange,
    loadActivities,
    resetFilters,
    isPeriodeActive,
} = useVerifySuratPermohonanKpActions(props.filters)

const viewFile = (id: number, type: string) => {
    window.open(
        route('pdf.surat-permohonan-kp.view-file', {
            suratPermohonanKp: id,
            type,
            t: new Date().getTime(),
        }),
        '_blank',
    )
}

const fileViewUrl = (type: string, id: number) => {
    return route('pdf.surat-permohonan-kp.view-file', {
        suratPermohonanKp: id,
        type,
        t: new Date().getTime(),
    })
}

const statusOptions = computed(() => [
    { label: 'Semua Status Verifikasi', value: '' },
    { label: 'Menunggu Verifikasi', value: 'MENUNGGU_VERIFIKASI' },
    { label: 'Diterima', value: 'DITERIMA' },
    { label: 'Ditolak', value: 'DITOLAK' },
])

const selectedStatusLabel = computed(() => {
    const selected = statusOptions.value.find(
        opt => opt.value === filterParams.status,
    )
    return selected ? selected.label : 'Semua Status Verifikasi'
})

const periodeOptions = computed(() => {
    const opts = [{ label: 'Semua Periode', value: 'all' }]
    if (props.periodes) {
        props.periodes.forEach(p => {
            opts.push({
                label: formatPeriodeLabel(p),
                value: `${p.tahun_akademik}|${p.semester}`,
            })
        })
    }
    return opts
})

const selectedPeriodeLabel = computed(() => {
    if (!filterParams.tahun_akademik && !filterParams.semester)
        return 'Semua Periode'
    return formatPeriodeLabel({
        tahun_akademik: filterParams.tahun_akademik,
        semester: filterParams.semester,
    })
})

const formatPeriodeKp = (kpCase: any) => {
    if (!kpCase?.periode) return '-'

    const periode = kpCase.periode
    const ta_parts = periode.tahun_akademik?.split('/') || []
    const tahun_mulai = ta_parts[0] || new Date().getFullYear()
    const tahun_selesai = ta_parts[1] || new Date().getFullYear()

    const semester_value =
        typeof periode.semester === 'object' && periode.semester?.value
            ? periode.semester.value
            : periode.semester

    const semester_text = String(semester_value).toLowerCase()

    if (semester_text === 'ganjil') {
        return `Bulan Desember ${tahun_mulai} s/d Februari ${tahun_selesai}`
    } else if (semester_text === 'genap') {
        return `Bulan Juni ${tahun_selesai} s/d Agustus ${tahun_selesai}`
    } else {
        return `Periode ${String(semester_text).toUpperCase()} ${tahun_mulai}/${tahun_selesai}`
    }
}

const formatPeriodeLabel = (periode: any): string => {
    if (!periode) return '-'

    const semester_value =
        typeof periode.semester === 'object' && periode.semester?.value
            ? periode.semester.value
            : periode.semester

    const semester_text = semester_value
        ? String(semester_value).charAt(0).toUpperCase() +
          String(semester_value).slice(1).toLowerCase()
        : ''

    return `${periode.tahun_akademik} ${semester_text}`
}
</script>
