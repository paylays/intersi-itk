<template>
    <Head title="Penilaian KP" />

    <AuthenticatedLayout title="Penilaian KP">
        <PageBreadcrumb pageTitle="Penilaian KP" class="mb-6" />

        <!-- ================================================================
             SUMMARY STATS CARDS
        ================================================================ -->
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-6 mb-6">
            <!-- Total -->
            <div
                class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03] flex flex-col gap-1"
            >
                <p class="text-xs text-gray-500 dark:text-gray-400">Total</p>
                <h4 class="text-2xl font-bold text-gray-800 dark:text-white">
                    {{ summaryStats.total }}
                </h4>
                <div
                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/10 mt-1"
                >
                    <v-icon name="hi-solid-academic-cap" scale="0.9" />
                </div>
            </div>

            <!-- Menunggu Dosen -->
            <div
                class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03] flex flex-col gap-1"
            >
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Menunggu Dosen
                </p>
                <h4
                    class="text-2xl font-bold text-warning-600 dark:text-warning-400"
                >
                    {{ summaryStats.menunggu_dosen }}
                </h4>
                <div
                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-warning-50 text-warning-500 dark:bg-warning-500/10 mt-1"
                >
                    <v-icon name="hi-solid-clock" scale="0.9" />
                </div>
            </div>

            <!-- Menunggu Lapangan -->
            <div
                class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03] flex flex-col gap-1"
            >
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Menunggu Lapangan
                </p>
                <h4
                    class="text-2xl font-bold text-warning-600 dark:text-warning-400"
                >
                    {{ summaryStats.menunggu_pembimbing_lapangan }}
                </h4>
                <div
                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-warning-50 text-warning-500 dark:bg-warning-500/10 mt-1"
                >
                    <v-icon name="hi-solid-office-building" scale="0.9" />
                </div>
            </div>

            <!-- Siap Finalisasi -->
            <div
                class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03] flex flex-col gap-1"
            >
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Siap Finalisasi
                </p>
                <h4
                    class="text-2xl font-bold text-success-600 dark:text-success-400"
                >
                    {{ summaryStats.siap_finalisasi }}
                </h4>
                <div
                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-success-50 text-success-500 dark:bg-success-500/10 mt-1"
                >
                    <v-icon name="hi-solid-check-circle" scale="0.9" />
                </div>
            </div>

            <!-- Lulus -->
            <div
                class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03] flex flex-col gap-1"
            >
                <p class="text-xs text-gray-500 dark:text-gray-400">Lulus</p>
                <h4
                    class="text-2xl font-bold text-success-600 dark:text-success-400"
                >
                    {{ summaryStats.lulus }}
                </h4>
                <div
                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-success-50 text-success-500 dark:bg-success-500/10 mt-1"
                >
                    <v-icon name="hi-solid-badge-check" scale="0.9" />
                </div>
            </div>

            <!-- Tidak Lulus -->
            <div
                class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03] flex flex-col gap-1"
            >
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Tidak Lulus
                </p>
                <h4
                    class="text-2xl font-bold text-error-600 dark:text-error-400"
                >
                    {{ summaryStats.tidak_lulus }}
                </h4>
                <div
                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-error-50 text-error-500 dark:bg-error-500/10 mt-1"
                >
                    <v-icon name="hi-solid-x-circle" scale="0.9" />
                </div>
            </div>
        </div>

        <!-- ================================================================
             FILTER BAR
        ================================================================ -->
        <div class="mb-4 flex flex-col md:flex-row gap-4 md:items-center">
            <!-- DROPDOWN PERIODE -->
            <div class="flex items-center gap-3">
                <span
                    class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"
                >
                    Periode:
                </span>
                <DefaultDropdown
                    :label="selectedPeriodeLabel"
                    :items="dropdownPeriodeItems"
                    @select="(item: any) => switchPeriode(item.id)"
                >
                    <template #label>
                        <div class="flex items-center gap-1.5 px-1">
                            <v-icon
                                v-if="isActivePeriode"
                                name="bi-dot"
                                scale="2"
                                class="text-success-500 -ml-2 -mr-2"
                            />
                            <span>{{ selectedPeriodeLabel }}</span>
                        </div>
                    </template>
                    <template #item="{ item }: any">
                        <div class="flex items-center justify-between w-full">
                            <span>{{ item.label }}</span>
                            <v-icon
                                v-if="item.is_active"
                                name="bi-dot"
                                scale="2"
                                class="text-success-500"
                            />
                        </div>
                    </template>
                </DefaultDropdown>
            </div>

            <div
                class="h-8 w-px bg-gray-200 dark:bg-gray-800 hidden md:block"
            ></div>

            <!-- Kelengkapan filter -->
            <div class="relative z-20">
                <DefaultDropdown
                    :label="selectedKelengkapanLabel"
                    :items="kelengkapanOptions"
                    @select="
                        (item: any) => (filterParams.kelengkapan = item.value)
                    "
                />
            </div>

            <!-- Status KP filter -->
            <div class="relative z-20">
                <DefaultDropdown
                    :label="selectedStatusKpLabel"
                    :items="statusKpOptions"
                    @select="
                        (item: any) => (filterParams.status_kp = item.value)
                    "
                />
            </div>

            <!-- Reset -->
            <button
                v-if="hasActiveFilters"
                @click="resetFilters"
                class="inline-flex items-center gap-1.5 text-sm font-medium text-error-500 hover:text-error-600 transition-colors"
                title="Reset filter"
            >
                <v-icon name="hi-refresh" scale="0.9" />
                Reset
            </button>
        </div>

        <!-- ================================================================
             MAIN PANEL: DOSEN LIST (left) + MAHASISWA DETAIL (right)
        ================================================================ -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            <!-- ============================================================
                 KOLOM KIRI: DAFTAR DOSEN
            ============================================================ -->
            <div
                class="lg:col-span-1 border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 rounded-2xl flex flex-col shadow-sm overflow-hidden"
                style="height: calc(100vh - 22rem); min-height: 480px"
            >
                <!-- Header -->
                <div
                    class="p-4 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center bg-gray-50/50 dark:bg-gray-800/30"
                >
                    <h5
                        class="font-semibold text-gray-800 dark:text-gray-200 flex items-center gap-2 text-sm"
                    >
                        <v-icon name="fa-user-tie" class="text-brand-500" />
                        Daftar Dosen Pembimbing
                    </h5>
                    <Badge
                        color="primary"
                        variant="solid"
                        size="sm"
                        class="shadow-sm"
                    >
                        {{ dosenGroups.length }}
                    </Badge>
                </div>

                <!-- Scrollable list -->
                <div
                    class="p-3 overflow-y-auto flex-1 custom-scrollbar space-y-2"
                >
                    <button
                        v-for="group in dosenGroups"
                        :key="group.key"
                        type="button"
                        class="w-full text-left rounded-xl border transition-all duration-150 overflow-hidden focus:outline-none"
                        :class="
                            group.key === selectedDosenKey
                                ? 'border-brand-400 dark:border-brand-500 shadow-sm ring-2 ring-brand-500/20'
                                : 'border-gray-200 dark:border-gray-700 hover:border-brand-200 dark:hover:border-brand-500/40'
                        "
                        @click="selectDosen(group.key)"
                    >
                        <!-- Dosen header row -->
                        <div
                            class="flex items-center gap-2.5 px-3 py-2.5 bg-white dark:bg-gray-800"
                            :class="
                                group.key === selectedDosenKey
                                    ? 'bg-brand-50/60 dark:bg-brand-500/10'
                                    : ''
                            "
                        >
                            <!-- Avatar placeholder -->
                            <div
                                class="shrink-0 flex h-8 w-8 items-center justify-center rounded-full bg-brand-100 dark:bg-brand-500/20 text-brand-600 dark:text-brand-400"
                            >
                                <v-icon name="fa-user-tie" scale="0.85" />
                            </div>

                            <div class="min-w-0 flex-1">
                                <h6
                                    class="text-xs font-semibold text-gray-800 dark:text-gray-100 truncate"
                                    :title="group.nama"
                                >
                                    {{ truncateText(group.nama) }}
                                </h6>
                                <p
                                    v-if="group.nip"
                                    class="text-[10px] text-gray-400 dark:text-gray-500 mt-0.5"
                                >
                                    {{ group.nip }}
                                </p>
                            </div>

                            <Badge
                                color="info"
                                variant="light"
                                size="sm"
                                class="shrink-0"
                            >
                                {{ group.totalMahasiswa }}
                            </Badge>
                        </div>

                        <!-- Mini stats row -->
                        <div
                            class="flex gap-2 px-3 py-2 border-t border-gray-100 dark:border-gray-700/60 bg-gray-50/60 dark:bg-gray-800/40 flex-wrap"
                        >
                            <Badge color="success" variant="light" size="sm">
                                <v-icon
                                    name="hi-solid-check"
                                    scale="0.7"
                                    class="mr-0.5"
                                />
                                {{ group.siapFinalisasi }}
                                Siap
                            </Badge>
                            <Badge color="warning" variant="light" size="sm">
                                {{ group.nilaiDosenLengkap }}/{{
                                    group.totalMahasiswa
                                }}
                                Dosen
                            </Badge>
                            <Badge color="light" variant="light" size="sm">
                                {{ group.nilaiLapanganLengkap }}/{{
                                    group.totalMahasiswa
                                }}
                                Lap.
                            </Badge>
                        </div>
                    </button>

                    <!-- Empty state -->
                    <div
                        v-if="!dosenGroups.length"
                        class="py-16 flex flex-col items-center justify-center text-center"
                    >
                        <div
                            class="w-14 h-14 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-3"
                        >
                            <v-icon
                                name="hi-solid-users"
                                class="text-gray-400"
                                scale="1.5"
                            />
                        </div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Tidak ada dosen pada filter ini.
                        </p>
                    </div>
                </div>
            </div>

            <!-- ============================================================
                 KOLOM KANAN: DETAIL MAHASISWA BIMBINGAN
            ============================================================ -->
            <div
                class="lg:col-span-2 border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 rounded-2xl flex flex-col shadow-sm overflow-hidden"
                style="height: calc(100vh - 22rem); min-height: 480px"
            >
                <template v-if="selectedDosen">
                    <!-- Dosen detail header -->
                    <div
                        class="p-4 border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-800/30 flex items-center justify-between gap-3"
                    >
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-100 dark:bg-brand-500/20 text-brand-600 dark:text-brand-400"
                            >
                                <v-icon name="fa-user-tie" scale="1" />
                            </div>
                            <div>
                                <h5
                                    class="font-semibold text-gray-800 dark:text-gray-200 text-sm leading-tight"
                                >
                                    {{ selectedDosen.nama }}
                                </h5>
                                <p
                                    class="text-xs text-gray-400 dark:text-gray-500 mt-0.5"
                                >
                                    {{
                                        selectedDosen.nip ||
                                        'NIP belum tersedia'
                                    }}
                                </p>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2 items-center">
                            <Badge color="success" variant="light" size="sm">
                                <v-icon
                                    name="hi-solid-check-circle"
                                    scale="0.75"
                                    class="mr-0.5"
                                />
                                {{ selectedDosen.siapFinalisasi }} Siap
                            </Badge>
                            <Badge color="primary" variant="solid" size="sm">
                                {{ selectedDosen.totalMahasiswa }} Mhs
                            </Badge>
                        </div>
                    </div>

                    <!-- Mahasiswa cards -->
                    <div
                        class="p-4 overflow-y-auto flex-1 custom-scrollbar space-y-3"
                    >
                        <div
                            v-for="row in selectedMahasiswa"
                            :key="row.id"
                            class="rounded-xl border bg-white dark:bg-gray-800/60 transition-all duration-150 hover:-translate-y-0.5 hover:shadow-md overflow-hidden"
                            :class="
                                row.is_finalized
                                    ? 'border-success-300 dark:border-success-500/40'
                                    : row.can_finalize
                                      ? 'border-warning-300 dark:border-warning-500/40'
                                      : 'border-gray-200 dark:border-gray-700'
                            "
                        >
                            <!-- Card header: Mahasiswa + Status -->
                            <div
                                class="flex items-start justify-between gap-3 px-4 py-3 border-b border-gray-100 dark:border-gray-700/60"
                            >
                                <div class="min-w-0 flex-1">
                                    <p
                                        class="font-semibold text-sm text-gray-800 dark:text-gray-100 truncate"
                                        :title="row.mahasiswa?.nama"
                                    >
                                        {{ row.mahasiswa?.nama || '-' }}
                                    </p>
                                    <p
                                        class="text-xs text-gray-400 dark:text-gray-500 mt-0.5"
                                    >
                                        {{ row.mahasiswa?.nim || '-' }}
                                        <span
                                            v-if="row.periode"
                                            class="ml-2 opacity-70"
                                        >
                                            · {{ row.periode.tahun_akademik }}
                                            {{ row.periode.semester }}
                                        </span>
                                    </p>
                                </div>
                                <div
                                    class="shrink-0 flex flex-col items-end gap-1"
                                >
                                    <Badge
                                        :color="
                                            statusColor(row.status_kp_color)
                                        "
                                        variant="light"
                                        size="sm"
                                    >
                                        {{
                                            formatStatusLabel(
                                                row.status_kp_label,
                                            )
                                        }}
                                    </Badge>
                                    <Badge
                                        v-if="row.is_finalized"
                                        color="success"
                                        variant="solid"
                                        size="sm"
                                    >
                                        <v-icon
                                            name="hi-solid-lock-closed"
                                            scale="0.7"
                                            class="mr-0.5"
                                        />
                                        Final
                                    </Badge>
                                    <Badge
                                        v-else-if="row.can_finalize"
                                        color="warning"
                                        variant="light"
                                        size="sm"
                                    >
                                        Siap Finalisasi
                                    </Badge>
                                </div>
                            </div>

                            <!-- Card body: Scores + Actions -->
                            <div
                                class="flex items-center justify-between gap-4 px-4 py-3 flex-wrap"
                            >
                                <!-- Scores -->
                                <div class="flex gap-6 flex-wrap">
                                    <!-- Nilai Dosen -->
                                    <div class="text-center">
                                        <p
                                            class="text-[10px] text-gray-400 dark:text-gray-500 mb-1 uppercase tracking-wide"
                                        >
                                            Nilai Dosen
                                        </p>
                                        <p
                                            class="text-sm font-bold"
                                            :class="
                                                row.penilaian_dosen?.complete
                                                    ? 'text-gray-800 dark:text-gray-100'
                                                    : 'text-gray-400 dark:text-gray-600'
                                            "
                                        >
                                            {{
                                                formatScore(
                                                    row.penilaian_dosen
                                                        ?.nilai_akhir,
                                                )
                                            }}
                                        </p>
                                        <div
                                            class="mt-1 h-1 w-10 rounded-full mx-auto"
                                            :class="
                                                row.penilaian_dosen?.complete
                                                    ? 'bg-success-400'
                                                    : 'bg-gray-200 dark:bg-gray-700'
                                            "
                                        />
                                    </div>

                                    <!-- Nilai Lapangan -->
                                    <div class="text-center">
                                        <p
                                            class="text-[10px] text-gray-400 dark:text-gray-500 mb-1 uppercase tracking-wide"
                                        >
                                            Nilai P.Lapangan
                                        </p>
                                        <p
                                            class="text-sm font-bold"
                                            :class="
                                                row
                                                    .penilaian_pembimbing_lapangan
                                                    ?.complete
                                                    ? 'text-gray-800 dark:text-gray-100'
                                                    : 'text-gray-400 dark:text-gray-600'
                                            "
                                        >
                                            {{
                                                formatScore(
                                                    row
                                                        .penilaian_pembimbing_lapangan
                                                        ?.nilai_akhir,
                                                )
                                            }}
                                        </p>
                                        <div
                                            class="mt-1 h-1 w-10 rounded-full mx-auto"
                                            :class="
                                                row
                                                    .penilaian_pembimbing_lapangan
                                                    ?.complete
                                                    ? 'bg-success-400'
                                                    : 'bg-gray-200 dark:bg-gray-700'
                                            "
                                        />
                                    </div>

                                    <!-- Nilai Akhir KP -->
                                    <div
                                        class="text-center border-l border-gray-200 dark:border-gray-700 pl-6"
                                    >
                                        <p
                                            class="text-[10px] text-gray-400 dark:text-gray-500 mb-1 uppercase tracking-wide"
                                        >
                                            Nilai Akhir KP
                                        </p>
                                        <p
                                            class="text-base font-bold"
                                            :class="
                                                row.nilai_akhir_kp != null
                                                    ? 'text-success-600 dark:text-success-400'
                                                    : 'text-gray-400 dark:text-gray-600'
                                            "
                                        >
                                            {{
                                                formatScore(row.nilai_akhir_kp)
                                            }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div
                                    class="flex items-center gap-2 flex-shrink-0 flex-wrap"
                                >
                                    <!-- Form KP-006 -->
                                    <a
                                        v-if="isFormKp006Available(row)"
                                        :href="
                                            route('pdf.view.form-kp006', {
                                                kpCase: row.id,
                                            })
                                        "
                                        target="_blank"
                                        class="inline-flex items-center gap-1 text-xs font-medium text-error-500 hover:text-error-600 transition-colors"
                                        title="Download Form KP-006"
                                    >
                                        <v-icon
                                            name="bi-file-earmark-pdf-fill"
                                            scale="0.9"
                                        />
                                        Form KP-006
                                    </a>
                                    <span
                                        v-else
                                        class="inline-flex items-center gap-1 text-xs font-medium text-gray-300 dark:text-gray-600 cursor-not-allowed"
                                        title="Tersedia setelah nilai difinalisasi"
                                    >
                                        <v-icon
                                            name="bi-file-earmark-pdf-fill"
                                            scale="0.9"
                                        />
                                        Form KP-006
                                    </span>

                                    <!-- Detail button (Modal Review) -->
                                    <button
                                        @click="openReviewModal(row)"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg bg-brand-50 text-brand-600 hover:bg-brand-100 dark:bg-brand-500/15 dark:text-brand-400 dark:hover:bg-brand-500/25 transition-colors"
                                    >
                                        <v-icon
                                            name="hi-solid-eye"
                                            scale="0.85"
                                        />
                                        Detail
                                    </button>

                                    <!-- Finalisasi button -->
                                    <button
                                        v-if="row.can_finalize"
                                        type="button"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg bg-success-500 text-white hover:bg-success-600 transition-colors shadow-sm"
                                        @click="openFinalizeModal(row.id)"
                                    >
                                        <v-icon
                                            name="hi-solid-check-circle"
                                            scale="0.85"
                                        />
                                        Finalisasi
                                    </button>

                                    <!-- Batal Finalisasi button -->
                                    <button
                                        v-if="row.is_finalized"
                                        type="button"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg bg-error-50 text-error-600 hover:bg-error-100 dark:bg-error-500/15 dark:text-error-400 dark:hover:bg-error-500/25 transition-colors"
                                        @click="openUnfinalizeModal(row.id)"
                                        title="Batalkan Finalisasi"
                                    >
                                        <v-icon
                                            name="hi-solid-lock-open"
                                            scale="0.85"
                                        />
                                        Batal Finalisasi
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Empty state for mahasiswa -->
                        <div
                            v-if="!selectedMahasiswa.length"
                            class="py-16 flex flex-col items-center justify-center text-center"
                        >
                            <div
                                class="w-14 h-14 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-3"
                            >
                                <v-icon
                                    name="hi-solid-user-group"
                                    class="text-gray-400"
                                    scale="1.5"
                                />
                            </div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Tidak ada mahasiswa bimbingan untuk dosen ini.
                            </p>
                        </div>
                    </div>
                </template>

                <!-- No dosen selected -->
                <div
                    v-else
                    class="flex-1 flex flex-col items-center justify-center text-center p-8"
                >
                    <div
                        class="w-16 h-16 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-4"
                    >
                        <v-icon
                            name="fa-user-tie"
                            class="text-gray-400"
                            scale="1.5"
                        />
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Pilih dosen pembimbing untuk melihat detail mahasiswa.
                    </p>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-4 flex justify-end" v-if="(kpCases.last_page ?? 1) > 1">
            <Pagination
                :total-pages="kpCases.last_page ?? 1"
                :initial-page="kpCases.current_page ?? 1"
                @page-change="handlePageChange"
            />
        </div>

        <!-- ================================================================
             MODAL: Konfirmasi Finalisasi
        ================================================================ -->
        <Modal
            v-if="isFinalizeModalOpen"
            :fullScreenBackdrop="true"
            @close="isFinalizeModalOpen = false"
        >
            <template #body>
                <div
                    class="relative w-full max-w-md bg-white rounded-3xl dark:bg-gray-900 overflow-hidden shadow-2xl m-4 p-8"
                >
                    <div class="text-center">
                        <div class="flex justify-center mb-6">
                            <div
                                class="flex items-center justify-center bg-success-50 dark:bg-success-500/15 text-success-500 rounded-full w-20 h-20"
                            >
                                <v-icon
                                    name="hi-solid-check-circle"
                                    scale="2.5"
                                />
                            </div>
                        </div>
                        <h4
                            class="mb-2 text-xl font-bold text-gray-800 dark:text-white/90"
                        >
                            Finalisasi Nilai KP?
                        </h4>
                        <p
                            class="text-sm leading-6 text-gray-500 dark:text-gray-400 mb-8"
                        >
                            Nilai KP mahasiswa ini akan
                            <strong>difinalisasi dan dikunci</strong>. Tindakan
                            ini tidak dapat dibatalkan.
                        </p>
                        <div
                            class="flex items-center justify-center w-full gap-3"
                        >
                            <Button
                                variant="outline"
                                @click="isFinalizeModalOpen = false"
                            >
                                Batal
                            </Button>
                            <Button
                                class="!bg-success-500 hover:!bg-success-600 text-white border-none"
                                @click="confirmFinalize"
                            >
                                <v-icon
                                    name="hi-solid-check"
                                    scale="0.9"
                                    class="mr-1"
                                />
                                Ya, Finalisasi
                            </Button>
                        </div>
                    </div>
                </div>
            </template>
        </Modal>

        <!-- ================================================================
             MODAL: Konfirmasi Batal Finalisasi
        ================================================================ -->
        <Modal
            v-if="isUnfinalizeModalOpen"
            :fullScreenBackdrop="true"
            @close="isUnfinalizeModalOpen = false"
        >
            <template #body>
                <div
                    class="relative w-full max-w-md bg-white rounded-3xl dark:bg-gray-900 overflow-hidden shadow-2xl m-4 p-8"
                >
                    <div class="text-center">
                        <div class="flex justify-center mb-6">
                            <div
                                class="flex items-center justify-center bg-error-50 dark:bg-error-500/15 text-error-500 rounded-full w-20 h-20"
                            >
                                <v-icon name="hi-solid-lock-open" scale="2.5" />
                            </div>
                        </div>
                        <h4
                            class="mb-2 text-xl font-bold text-gray-800 dark:text-white/90"
                        >
                            Batal Finalisasi Nilai?
                        </h4>
                        <p
                            class="text-sm leading-6 text-gray-500 dark:text-gray-400 mb-8"
                        >
                            Finalisasi nilai KP mahasiswa ini akan
                            <strong>dibatalkan</strong>. Status akan kembali ke
                            proses dan nilai dapat diubah kembali.
                        </p>
                        <div
                            class="flex items-center justify-center w-full gap-3"
                        >
                            <Button
                                variant="outline"
                                @click="isUnfinalizeModalOpen = false"
                            >
                                Kembali
                            </Button>
                            <Button
                                class="!bg-error-500 hover:!bg-error-600 text-white border-none"
                                @click="confirmUnfinalize"
                            >
                                <v-icon
                                    name="hi-solid-check"
                                    scale="0.9"
                                    class="mr-1"
                                />
                                Ya, Batalkan
                            </Button>
                        </div>
                    </div>
                </div>
            </template>
        </Modal>

        <!-- Quick Review Modal -->
        <Modal
            v-if="isReviewModalOpen"
            @close="closeReviewModal"
            :fullScreenBackdrop="true"
        >
            <template #body>
                <div
                    class="relative w-full max-w-4xl bg-white rounded-3xl dark:bg-gray-900 overflow-hidden shadow-2xl m-4"
                >
                    <div class="h-2 bg-brand-500 w-full"></div>
                    <div
                        class="p-6 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between bg-white dark:bg-gray-900"
                    >
                        <h3 class="text-xl font-bold dark:text-white">
                            Quick Review Penilaian KP
                        </h3>
                        <button
                            @click="closeReviewModal"
                            class="p-2 text-gray-400 hover:text-gray-600 transition-colors"
                        >
                            <v-icon name="hi-solid-x" scale="1.2" />
                        </button>
                    </div>

                    <div
                        class="p-6 max-h-[75vh] overflow-y-auto custom-scrollbar"
                    >
                        <!-- Student Profile -->
                        <ProfileCard
                            v-if="selectedReviewData?.mahasiswa?.user"
                            :user="selectedReviewData.mahasiswa.user"
                            user-role="Mahasiswa"
                            :user-photo-url="studentPhotoUrl"
                            :hide-actions="true"
                            class="bg-white dark:bg-white/[0.03] border-gray-100 dark:border-gray-800 mb-8"
                        />

                        <!-- Mitra & Periode Details -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                            <!-- Mitra Details -->
                            <div
                                class="flex flex-col justify-between p-5 bg-brand-50/50 dark:bg-brand-500/5 rounded-2xl border border-brand-100 dark:border-brand-500/20"
                            >
                                <div class="flex items-center gap-4">
                                    <div
                                        class="size-12 rounded-xl bg-brand-500 text-white flex items-center justify-center shadow-lg shadow-brand-500/20 shrink-0"
                                    >
                                        <v-icon
                                            name="hi-solid-office-building"
                                            scale="1.2"
                                        />
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p
                                            class="text-[10px] font-semibold text-brand-600 dark:text-brand-400 uppercase tracking-wider"
                                        >
                                            Mitra Kerja Praktik
                                        </p>
                                        <h4
                                            class="text-lg font-bold text-gray-800 dark:text-white leading-tight mt-0.5 truncate"
                                        >
                                            {{
                                                selectedReviewData?.mitra
                                                    ?.nama || 'Belum Ditentukan'
                                            }}
                                        </h4>
                                    </div>
                                </div>
                                <div
                                    v-if="selectedReviewData?.mitra?.alamat"
                                    class="mt-4 pt-4 border-t border-brand-100 dark:border-brand-500/10"
                                >
                                    <p
                                        class="text-[10px] text-gray-500 dark:text-gray-400 mb-1 flex items-center gap-1"
                                    >
                                        <v-icon
                                            name="hi-solid-location-marker"
                                            scale="0.8"
                                        />
                                        Alamat Mitra
                                    </p>
                                    <p
                                        class="text-xs font-medium text-gray-700 dark:text-gray-300 line-clamp-2"
                                    >
                                        {{ selectedReviewData?.mitra?.alamat }}
                                    </p>
                                </div>
                            </div>

                            <!-- Periode Details -->
                            <div
                                class="flex items-center gap-4 p-5 bg-success-50/50 dark:bg-success-500/5 rounded-2xl border border-success-100 dark:border-success-500/20 self-start"
                            >
                                <div
                                    class="size-12 rounded-xl bg-success-500 text-white flex items-center justify-center shadow-lg shadow-success-500/20 shrink-0"
                                >
                                    <v-icon
                                        name="hi-solid-calendar"
                                        scale="1.2"
                                    />
                                </div>
                                <div>
                                    <p
                                        class="text-[10px] font-semibold text-success-600 dark:text-success-400 uppercase tracking-wider"
                                    >
                                        Periode KP
                                    </p>
                                    <h4
                                        class="text-lg font-bold text-gray-800 dark:text-white leading-tight mt-0.5"
                                    >
                                        {{
                                            formatPeriodeLabel(
                                                selectedReviewData?.periode,
                                            )
                                        }}
                                    </h4>
                                </div>
                            </div>
                        </div>

                        <!-- Assessment Panels -->
                        <div class="space-y-6">
                            <PanelPenilaianDosen
                                :kp-case-id="selectedReviewData?.id"
                                :penilaian="selectedReviewData?.penilaian_dosen"
                                :is-finalized="selectedReviewData?.is_finalized"
                                view-mode="koorpro"
                            />

                            <PanelPenilaianPembimbingLapangan
                                :kp-case-id="selectedReviewData?.id!"
                                :penilaian="
                                    selectedReviewData?.penilaian_pembimbing_lapangan
                                "
                                :pendaftaran-seminar-hasil-kp="
                                    selectedReviewData?.pendaftaran_seminar_hasil_kp
                                "
                                :is-finalized="selectedReviewData?.is_finalized"
                                view-mode="koorpro"
                            />
                        </div>
                    </div>

                    <div
                        class="p-4 border-t border-gray-100 dark:border-gray-800 flex justify-end"
                    >
                        <Button variant="outline" @click="closeReviewModal"
                            >Tutup Quick Review</Button
                        >
                    </div>
                </div>
            </template>
        </Modal>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { Head, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageBreadcrumb from '@/Components/Common/PageBreadcrumb.vue'
import Badge from '@/Components/Common/Badge.vue'
import ProfileCard from '@/Components/ProfileCard.vue'
import PanelPenilaianDosen from './Partials/PanelPenilaianDosen.vue'
import PanelPenilaianPembimbingLapangan from './Partials/PanelPenilaianPembimbingLapangan.vue'
import { usePhotoUrl } from '@/Composables/usePhotoUrl'
import Button from '@/Components/Common/Button.vue'
import Modal from '@/Components/Common/Modal.vue'
import DefaultDropdown from '@/Components/Common/DefaultDropdown.vue'
import Pagination from '@/Components/PaginationWithText.vue'
import type { Dosen } from '@/types'

import {
    useMonitoringPenilaianActions,
    type KpCaseRow,
} from '@/Composables/Penilaian/useMonitoringPenilaianActions'

// ---------------------------------------------------------------------------
// Props
// ---------------------------------------------------------------------------

const props = defineProps<{
    kpCases: {
        data: KpCaseRow[]
        links: Array<any>
        from?: number
        current_page?: number
        last_page?: number
    }
    dosens: Array<Pick<Dosen, 'id' | 'nama_dosen' | 'nip'>>
    summaryStats: {
        total: number
        siap_finalisasi: number
        menunggu_dosen: number
        menunggu_pembimbing_lapangan: number
        lulus: number
        tidak_lulus: number
    }
    filters?: {
        search?: string
        kelengkapan?: string
        status_kp?: string
        periode_id?: number
    }
    periodes: Array<{
        id: number
        semester: string
        tahun_akademik: string
        is_active: boolean
    }>
    selectedPeriodeId: number
}>()

// ---------------------------------------------------------------------------
// Composable
// ---------------------------------------------------------------------------

const {
    filterParams,
    hasActiveFilters,
    resetFilters,
    handlePageChange,
    switchPeriode,
    dosenGroups,
    selectedDosenKey,
    selectedDosen,
    selectedMahasiswa,
    selectDosen,
    isFinalizeModalOpen,
    openFinalizeModal,
    confirmFinalize,
    // Unfinalize Modal
    isUnfinalizeModalOpen,
    openUnfinalizeModal,
    confirmUnfinalize,
    // Review Modal
    isReviewModalOpen,
    selectedReviewData,
    openReviewModal,
    closeReviewModal,
    isFormKp006Available,
    truncateText,
    formatScore,
    formatStatusLabel,
    statusColor,
} = useMonitoringPenilaianActions(props as any)

const { photoUrl: studentPhotoUrl } = usePhotoUrl(
    computed(() => selectedReviewData.value?.mahasiswa?.user?.photo),
)

const formatPeriodeLabel = (periode: any) => {
    if (!periode) return '-'
    return `${periode.tahun_akademik} ${periode.semester}`
}

// ---------------------------------------------------------------------------
// Dropdown options
// ---------------------------------------------------------------------------

const kelengkapanOptions = computed(() => [
    { label: 'Semua Kelengkapan', value: '' },
    { label: 'Siap Finalisasi', value: 'siap_finalisasi' },
    { label: 'Menunggu Dosen', value: 'menunggu_dosen' },
    {
        label: 'Menunggu Pembimbing Lapangan',
        value: 'menunggu_pembimbing_lapangan',
    },
])

const statusKpOptions = computed(() => [
    { label: 'Semua Status KP', value: '' },
    { label: 'Lulus KP', value: 'LULUS_KP' },
    { label: 'Tidak Lulus KP', value: 'TIDAK_LULUS_KP' },
])

const selectedKelengkapanLabel = computed(() => {
    return (
        kelengkapanOptions.value.find(
            o => o.value === filterParams.value.kelengkapan,
        )?.label || 'Semua Kelengkapan'
    )
})

const selectedStatusKpLabel = computed(() => {
    return (
        statusKpOptions.value.find(
            o => o.value === filterParams.value.status_kp,
        )?.label || 'Semua Status KP'
    )
})

// ---------------------------------------------------------------------------
// Period Dropdown Logic
// ---------------------------------------------------------------------------

const dropdownPeriodeItems = computed(() => {
    return props.periodes.map(p => ({
        ...p,
        label: `${p.tahun_akademik} ${p.semester}`,
    }))
})

const selectedPeriode = computed(() => {
    return props.periodes.find(p => p.id === filterParams.value.periode_id)
})

const selectedPeriodeLabel = computed(() => {
    return selectedPeriode.value
        ? `${selectedPeriode.value.tahun_akademik} ${selectedPeriode.value.semester}`
        : 'Pilih Periode'
})

const isActivePeriode = computed(() => {
    return selectedPeriode.value?.is_active ?? false
})
</script>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 5px;
    height: 5px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: rgba(156, 163, 175, 0.5);
    border-radius: 20px;
}
.dark .custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: rgba(75, 85, 99, 0.5);
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background-color: rgba(107, 114, 128, 0.8);
}
</style>
