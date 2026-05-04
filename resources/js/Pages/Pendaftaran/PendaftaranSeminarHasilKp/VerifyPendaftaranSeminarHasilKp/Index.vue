<template>
    <Head title="Verifikasi Seminar Hasil KP" />

    <AuthenticatedLayout>
        <PageBreadcrumb pageTitle="Verifikasi Seminar Hasil KP" />

        <!-- === SUMMARY STATS CARDS === -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-4 mb-6">
            <!-- Total -->
            <div
                class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]"
            >
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Total Pendaftar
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
                        <v-icon name="hi-solid-users" size="24" />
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
                    <span class="text-warning-500 font-medium font-medium"
                        >Verifikasi</span
                    >
                </div>
            </div>

            <!-- Lolos -->
            <div
                class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]"
            >
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Lolos
                        </p>
                        <h4
                            class="mt-1 text-2xl font-bold text-gray-800 dark:text-white"
                        >
                            {{ summaryStats.lolos }}
                        </h4>
                    </div>
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-success-50 text-success-500 dark:bg-success-500/10"
                    >
                        <v-icon name="hi-solid-check-circle" size="24" />
                    </div>
                </div>
                <div class="mt-3 flex items-center gap-1 text-xs">
                    <span class="text-success-500 font-medium font-medium"
                        >Terverifikasi</span
                    >
                </div>
            </div>

            <!-- Gagal -->
            <div
                class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]"
            >
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Gagal
                        </p>
                        <h4
                            class="mt-1 text-2xl font-bold text-gray-800 dark:text-white"
                        >
                            {{ summaryStats.gagal }}
                        </h4>
                    </div>
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-error-50 text-error-500 dark:bg-error-500/10"
                    >
                        <v-icon name="hi-solid-x" size="24" />
                    </div>
                </div>
                <div class="mt-3 flex items-center gap-1 text-xs">
                    <span class="text-error-500 font-medium font-medium"
                        >Verifikasi</span
                    >
                </div>
            </div>
        </div>

        <!-- === ROW 1: TABEL PENDAFTARAN SEMINAR HASIL KP === -->
        <div class="space-y-6">
            <ComponentCard
                title="Tabel Pendaftar Seminar Hasil KP"
                class="w-full"
            >
                <template #action>
                    <div class="flex gap-2">
                        <button
                            @click="handleExport('pdf')"
                            class="flex items-center justify-center rounded bg-error-500 py-1.5 px-3 text-sm font-medium text-white hover:bg-error-600 transition"
                            title="Export PDF"
                        >
                            <v-icon
                                name="bi-file-earmark-pdf-fill"
                                class="mr-1"
                            />
                            PDF
                        </button>
                        <button
                            @click="handleExport('excel')"
                            class="flex items-center justify-center rounded bg-success-500 py-1.5 px-3 text-sm font-medium text-white hover:bg-success-600 transition"
                            title="Export Excel"
                        >
                            <v-icon
                                name="bi-file-earmark-excel-fill"
                                class="mr-1"
                            />
                            Excel
                        </button>
                    </div>
                </template>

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

                        <!-- Periode Filter -->
                        <div class="relative z-20">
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
                            v-if="hasActiveFilters"
                            @click="resetFilters"
                            class="inline-flex items-center gap-1.5 text-sm font-medium text-error-500 hover:text-error-600 transition-colors ml-2"
                            title="Bersihkan semua filter"
                        >
                            <v-icon name="hi-refresh" scale="0.9" />
                            Reset
                        </button>
                    </div>
                </div>

                <!-- === TABEL PENDAFTARAN KP === -->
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
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider min-w-[120px]"
                                    >
                                        Periode
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider min-w-[200px]"
                                    >
                                        Mahasiswa
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider min-w-[200px]"
                                    >
                                        Judul & Mitra KP
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider min-w-[120px]"
                                    >
                                        Berkas Pengajuan
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider min-w-[120px]"
                                    >
                                        Status
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center min-w-[120px]"
                                    >
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody
                                class="divide-y divide-gray-100 dark:divide-gray-800"
                            >
                                <tr
                                    v-for="(item, index) in pendaftarans.data"
                                    :key="item.pendaftaran.id"
                                    class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors"
                                >
                                    <td
                                        class="px-6 py-4 text-sm whitespace-nowrap text-gray-600 dark:text-gray-400"
                                    >
                                        {{ (pendaftarans.from || 1) + index }}
                                    </td>
                                    <td
                                        class="px-6 py-4 text-sm whitespace-nowrap"
                                    >
                                        <div class="flex items-center">
                                            <v-icon
                                                v-if="
                                                    isPeriodeActive(
                                                        item.kpCase.periode,
                                                    )
                                                "
                                                name="hi-solid-cube"
                                                class="text-success-500 mr-2 text-[10px]"
                                                title="Periode Aktif"
                                            />
                                            <span
                                                class="capitalize text-gray-800 dark:text-gray-200 font-medium"
                                            >
                                                {{
                                                    formatPeriodeLabel(
                                                        item.kpCase.periode,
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
                                                class="font-medium text-gray-800 dark:text-gray-200 whitespace-nowrap"
                                            >
                                                {{
                                                    item.kpCase.mahasiswa?.nama
                                                }}
                                            </span>
                                            <span
                                                class="text-xs text-gray-500 mt-0.5"
                                            >
                                                {{ item.kpCase.mahasiswa?.nim }}
                                            </span>
                                        </div>
                                    </td>
                                    <td
                                        class="px-6 py-4 text-sm whitespace-nowrap"
                                    >
                                        <div class="flex flex-col gap-1">
                                            <span
                                                class="font-medium text-gray-800 dark:text-gray-200 truncate"
                                                :title="
                                                    item.pendaftaran.judul_kp
                                                "
                                            >
                                                {{
                                                    item.pendaftaran.judul_kp ||
                                                    'Tidak ada judul'
                                                }}
                                            </span>
                                            <span
                                                class="text-xs text-gray-500 max-w-[400px] truncate"
                                                :title="
                                                    item.kpCase?.mitra_final
                                                        ?.nama_mitra
                                                "
                                            >
                                                {{
                                                    item.kpCase?.mitra_final
                                                        ?.nama_mitra ||
                                                    'Tidak ada mitra'
                                                }}
                                            </span>
                                            <span
                                                class="text-xs text-gray-500 max-w-[400px] truncate"
                                                :title="
                                                    item.kpCase?.mitra_final
                                                        ?.alamat_mitra
                                                "
                                            >
                                                {{
                                                    item.kpCase?.mitra_final
                                                        ?.alamat_mitra || '-'
                                                }}
                                            </span>
                                        </div>
                                    </td>
                                    <td
                                        class="px-6 py-4 text-sm whitespace-nowrap"
                                    >
                                        <div class="flex flex-col gap-2">
                                            <button
                                                v-if="
                                                    item.pendaftaran
                                                        .file_laporan_kp_path
                                                "
                                                @click="
                                                    viewFile(
                                                        item.pendaftaran.id,
                                                        'laporan',
                                                    )
                                                "
                                                class="text-error-500 flex items-center gap-1.5 hover:underline text-xs text-left w-full"
                                            >
                                                <v-icon
                                                    name="bi-file-earmark-pdf-fill"
                                                    scale="0.8"
                                                /><span>Laporan KP</span>
                                            </button>
                                            <button
                                                v-if="
                                                    item.pendaftaran
                                                        .form_kp002_path
                                                "
                                                @click="
                                                    viewFile(
                                                        item.pendaftaran.id,
                                                        'form_kp002',
                                                    )
                                                "
                                                class="text-error-500 flex items-center gap-1.5 hover:underline text-xs text-left w-full"
                                            >
                                                <v-icon
                                                    name="bi-file-earmark-pdf-fill"
                                                    scale="0.8"
                                                /><span>Form KP-002</span>
                                            </button>
                                            <button
                                                v-if="
                                                    item.pendaftaran
                                                        .form_kp003_path
                                                "
                                                @click="
                                                    viewFile(
                                                        item.pendaftaran.id,
                                                        'form_kp003',
                                                    )
                                                "
                                                class="text-error-500 flex items-center gap-1.5 hover:underline text-xs text-left w-full"
                                            >
                                                <v-icon
                                                    name="bi-file-earmark-pdf-fill"
                                                    scale="0.8"
                                                /><span>Form KP-003</span>
                                            </button>
                                            <button
                                                v-if="
                                                    item.pendaftaran
                                                        .form_kp004_path
                                                "
                                                @click="
                                                    viewFile(
                                                        item.pendaftaran.id,
                                                        'form_kp004',
                                                    )
                                                "
                                                class="text-error-500 flex items-center gap-1.5 hover:underline text-xs text-left w-full"
                                            >
                                                <v-icon
                                                    name="bi-file-earmark-pdf-fill"
                                                    scale="0.8"
                                                /><span>Form KP-004</span>
                                            </button>
                                            <button
                                                v-if="
                                                    item.pendaftaran
                                                        .form_kp007_path
                                                "
                                                @click="
                                                    viewFile(
                                                        item.pendaftaran.id,
                                                        'form_kp007',
                                                    )
                                                "
                                                class="text-error-500 flex items-center gap-1.5 hover:underline text-xs text-left w-full"
                                            >
                                                <v-icon
                                                    name="bi-file-earmark-pdf-fill"
                                                    scale="0.8"
                                                /><span>Form KP-007</span>
                                            </button>

                                            <button
                                                v-if="
                                                    item.pendaftaran
                                                        .surat_publikasi_path
                                                "
                                                @click="
                                                    viewFile(
                                                        item.pendaftaran.id,
                                                        'surat_publikasi',
                                                    )
                                                "
                                                class="text-warning-500 flex items-center gap-1.5 hover:underline text-xs text-left w-full"
                                            >
                                                <v-icon
                                                    name="bi-file-earmark-pdf-fill"
                                                    scale="0.8"
                                                /><span>Surat Publikasi</span>
                                            </button>
                                            <button
                                                v-if="
                                                    item.pendaftaran
                                                        .surat_orisinalitas_path
                                                "
                                                @click="
                                                    viewFile(
                                                        item.pendaftaran.id,
                                                        'surat_orisinalitas',
                                                    )
                                                "
                                                class="text-warning-500 flex items-center gap-1.5 hover:underline text-xs text-left w-full"
                                            >
                                                <v-icon
                                                    name="bi-file-earmark-pdf-fill"
                                                    scale="0.8"
                                                /><span
                                                    >Surat Orisinalitas</span
                                                >
                                            </button>
                                            <button
                                                v-if="
                                                    item.pendaftaran
                                                        .surat_selesai_kp_path
                                                "
                                                @click="
                                                    viewFile(
                                                        item.pendaftaran.id,
                                                        'surat_selesai',
                                                    )
                                                "
                                                class="text-success-500 flex items-center gap-1.5 hover:underline text-xs text-left w-full"
                                            >
                                                <v-icon
                                                    name="bi-file-earmark-pdf-fill"
                                                    scale="0.8"
                                                /><span>Surat Selesai KP</span>
                                            </button>
                                            <button
                                                v-if="
                                                    item.pendaftaran
                                                        .sertifikat_selesai_kp_path
                                                "
                                                @click="
                                                    viewFile(
                                                        item.pendaftaran.id,
                                                        'sertifikat_selesai',
                                                    )
                                                "
                                                class="text-success-500 flex items-center gap-1.5 hover:underline text-xs text-left w-full"
                                            >
                                                <v-icon
                                                    name="bi-file-earmark-pdf-fill"
                                                    scale="0.8"
                                                /><span
                                                    >Sertifikat Selesai</span
                                                >
                                            </button>
                                        </div>
                                    </td>
                                    <td
                                        class="px-6 py-4 text-sm whitespace-nowrap text-center"
                                    >
                                        <Badge
                                            :color="
                                                getVerificationVariant(
                                                    item.pendaftaran.status,
                                                )
                                            "
                                            variant="light"
                                            size="sm"
                                        >
                                            {{
                                                getVerificationLabel(
                                                    item.pendaftaran.status,
                                                )
                                            }}
                                        </Badge>
                                        <div
                                            v-if="
                                                item.pendaftaran.status ===
                                                    'GAGAL_VERIFIKASI' &&
                                                item.pendaftaran
                                                    .catatan_penolakan
                                            "
                                            class="text-error-500 mt-1.5 text-xs"
                                        >
                                            <strong>Catatan:</strong>
                                            {{
                                                item.pendaftaran
                                                    .catatan_penolakan
                                            }}
                                        </div>
                                    </td>
                                    <td
                                        class="px-6 py-4 text-sm whitespace-nowrap text-center"
                                    >
                                        <div
                                            class="flex flex-wrap justify-center gap-1.5"
                                        >
                                            <!-- Tombol Terima -->
                                            <button
                                                v-if="
                                                    item.pendaftaran.status ===
                                                    'MENUNGGU_VERIFIKASI'
                                                "
                                                @click="
                                                    openVerificationModal(
                                                        item,
                                                        'LOLOS_VERIFIKASI',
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
                                                    item.pendaftaran.status ===
                                                    'MENUNGGU_VERIFIKASI'
                                                "
                                                @click="
                                                    openVerificationModal(
                                                        item,
                                                        'GAGAL_VERIFIKASI',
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

                                            <!-- Tombol Hapus -->
                                            <button
                                                v-if="
                                                    item.pendaftaran.can_delete
                                                "
                                                @click="openDeleteModal(item)"
                                                class="p-1 text-gray-400 transition-colors rounded-lg hover:text-error-500"
                                                title="Hapus"
                                            >
                                                <v-icon
                                                    name="hi-solid-trash"
                                                    scale="0.8"
                                                />
                                            </button>

                                            <!-- Tombol Lihat Riwayat -->
                                            <button
                                                @click="
                                                    loadActivities(
                                                        selectedKpCaseId ===
                                                            item.kpCase.id
                                                            ? null
                                                            : item.kpCase.id,
                                                    )
                                                "
                                                class="p-1 transition-colors rounded-lg hover:text-brand-500"
                                                :class="[
                                                    selectedKpCaseId ===
                                                    item.kpCase.id
                                                        ? 'bg-gray-100 text-brand-500 dark:bg-gray-700'
                                                        : 'text-gray-400',
                                                ]"
                                                :title="
                                                    selectedKpCaseId ===
                                                    item.kpCase.id
                                                        ? 'Tutup Riwayat'
                                                        : 'Lihat Riwayat'
                                                "
                                            >
                                                <v-icon
                                                    :name="
                                                        selectedKpCaseId ===
                                                        item.kpCase.id
                                                            ? 'hi-solid-eye-off'
                                                            : 'hi-solid-eye'
                                                    "
                                                    scale="0.8"
                                                />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="pendaftarans.data.length === 0">
                                    <td
                                        colspan="7"
                                        class="py-8 text-center text-sm whitespace-nowrap text-gray-500"
                                    >
                                        Tidak ada data pendaftaran seminar hasil
                                        KP.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div
                    class="flex justify-end"
                    v-if="pendaftarans.data.length > 0"
                >
                    <PaginationWithText
                        :total-pages="pendaftarans.last_page ?? 0"
                        :initial-page="pendaftarans.current_page ?? 1"
                        @page-change="handlePageChange"
                    />
                </div>
            </ComponentCard>
        </div>

        <!-- === ROW 2: RIWAYAT AKTIVITAS === -->
        <div class="mt-6" v-if="kpActivities">
            <ActivityCard
                :activities="kpActivities"
                mode="pendaftaran-seminar-hasil-kp"
                :fileViewUrl="fileViewUrl"
            >
                <template #title="{ resolvedTitle }">
                    {{ resolvedTitle }}
                    <template v-if="selectedKpCaseId">
                        -
                        <span class="text-blue-light-500">
                            {{
                                pendaftarans.data.find(
                                    item => item.kpCase.id === selectedKpCaseId,
                                )?.kpCase.mahasiswa?.nama || '-'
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
                        <div v-if="verificationStatus === 'LOLOS_VERIFIKASI'">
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
                                Konfirmasi Kelulusan
                            </h4>
                            <p
                                class="text-sm leading-6 text-gray-500 dark:text-gray-400 mb-6"
                            >
                                Apakah Anda yakin ingin meloloskan pendaftaran
                                ini?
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
                                Apakah Anda yakin ingin menolak pendaftaran ini?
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
                                    class="w-full rounded-lg border-[1.5px] border-stroke bg-transparent py-2 px-4 shadow-sm text-gray-800 outline-none transition focus:border-brand-500 active:border-brand-500 disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-brand-500"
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
                                    verificationStatus === 'LOLOS_VERIFIKASI'
                                        ? ''
                                        : '!bg-warning-500 hover:!bg-warning-600 border-none'
                                "
                                :disabled="form.processing"
                                @click="submitVerification"
                            >
                                <v-icon
                                    v-if="form.processing"
                                    name="hi-solid-refresh"
                                    animation="spin"
                                    class="mr-1"
                                />
                                {{
                                    verificationStatus === 'LOLOS_VERIFIKASI'
                                        ? 'Ya, Lolos'
                                        : 'Ya, Tolak'
                                }}
                            </Button>
                        </div>
                    </div>
                </div>
            </template>
        </Modal>

        <!-- MODAL HAPUS -->
        <Modal
            v-if="isDeleteModalOpen"
            @close="isDeleteModalOpen = false"
            :fullScreenBackdrop="true"
        >
            <template #body>
                <div
                    class="relative w-full max-w-md bg-white rounded-3xl dark:bg-gray-900 overflow-hidden shadow-2xl m-4 p-8"
                >
                    <div class="text-center">
                        <div class="flex justify-center mb-6">
                            <div
                                class="flex items-center justify-center bg-red-50 dark:bg-error-500/15 text-error-600 rounded-full size-20"
                            >
                                <v-icon
                                    name="hi-solid-information-circle"
                                    scale="2"
                                />
                            </div>
                        </div>
                        <h4
                            class="mb-2 text-2xl font-bold text-gray-800 dark:text-white/90"
                        >
                            Hapus Pendaftaran?
                        </h4>
                        <p
                            class="text-sm leading-6 text-gray-500 dark:text-gray-400"
                        >
                            Apakah Anda yakin ingin menghapus pendaftaran
                            seminar hasil mahasiswa
                            <strong class="text-gray-800 dark:text-gray-200">{{
                                selectedItem?.kpCase?.mahasiswa?.nama
                            }}</strong
                            >?
                            <br />
                            <span
                                class="text-error-500 text-xs mt-2 inline-block"
                            >
                                *Data pendaftaran yang terhapus tidak dapat
                                dipulihkan kembali.
                            </span>
                        </p>

                        <div
                            class="flex items-center justify-center w-full gap-3 mt-8"
                        >
                            <Button
                                variant="outline"
                                @click="isDeleteModalOpen = false"
                            >
                                Batal
                            </Button>
                            <Button
                                class="!bg-error-500 hover:!bg-error-600 text-white border-none"
                                @click="confirmDelete"
                            >
                                Ya, Hapus
                            </Button>
                        </div>
                    </div>
                </div>
            </template>
        </Modal>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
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

import { useVerifyPendaftaranSeminarHasilKpActions } from '@/Composables/Pendaftaran/useVerifyPendaftaranSeminarHasilKpActions'
import {
    getVerificationVariant,
    getVerificationLabel,
} from '@/Composables/useStatusHelpers'

import type { KpActivity } from '@/types'

const props = defineProps<{
    pendaftarans: {
        data: Array<{
            pendaftaran: any
            kpCase: any
        }>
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
        lolos: number
        gagal: number
    }
    kpActivities?: KpActivity[]
    selectedKpCaseId?: number | null
}>()

const {
    form,
    selectedItem,
    verificationStatus,
    verificationNote,
    isVerifyModalOpen,
    isDeleteModalOpen,
    filterParams,
    hasActiveFilters,
    openVerificationModal,
    submitVerification,
    openDeleteModal,
    confirmDelete,
    handleStatusSelect,
    handlePeriodeSelect,
    handlePageChange,
    loadActivities,
    resetFilters,
    isPeriodeActive,
    formatPeriodeLabel,
    handleExport,
} = useVerifyPendaftaranSeminarHasilKpActions(props.filters)

const viewFile = (id: number, type: string) => {
    window.open(
        route('pdf.pendaftaran.seminar.hasil.kp.view-file', {
            pendaftaranSeminarHasilKp: id,
            type,
            t: new Date().getTime(),
        }),
        '_blank',
    )
}

const fileViewUrl = (type: string, id: number) => {
    return route('pdf.pendaftaran.seminar.hasil.kp.view-file', {
        pendaftaranSeminarHasilKp: id,
        type,
        t: new Date().getTime(),
    })
}

const periodeOptions = computed(() => {
    const opts = [{ label: 'Semua Periode', value: 'all' }]
    if (props.periodes) {
        props.periodes.forEach(p => {
            const semester =
                String(p.semester).charAt(0).toUpperCase() +
                String(p.semester).slice(1)
            opts.push({
                label: `${p.tahun_akademik} ${semester}`,
                value: `${p.tahun_akademik}|${p.semester}`,
            })
        })
    }
    return opts
})

const statusOptions = computed(() => [
    { label: 'Semua Status Verifikasi', value: '' },
    { label: 'Menunggu Verifikasi', value: 'MENUNGGU_VERIFIKASI' },
    { label: 'Lolos Verifikasi', value: 'LOLOS_VERIFIKASI' },
    { label: 'Gagal Verifikasi', value: 'GAGAL_VERIFIKASI' },
])

const selectedPeriodeLabel = computed(() => {
    if (!filterParams.tahun_akademik || !filterParams.semester)
        return 'Semua Periode'
    const match = periodeOptions.value.find(
        opt =>
            opt.value ===
            `${filterParams.tahun_akademik}|${filterParams.semester}`,
    )
    return match ? match.label : 'Semua Periode'
})

const selectedStatusLabel = computed(() => {
    const selected = statusOptions.value.find(
        opt => opt.value === filterParams.status,
    )
    return selected ? selected.label : 'Semua Status Verifikasi'
})
</script>
