<template>
    <div class="grid grid-cols-1 gap-6">
        <div
            class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]"
        >
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h3
                        class="text-lg font-bold text-gray-800 dark:text-white/90"
                    >
                        Riwayat Pengajuan
                    </h3>
                </div>
            </div>

            <div
                v-if="proposalHistory && proposalHistory.length > 0"
                class="relative"
            >
                <!-- Timeline Line -->
                <div
                    class="absolute left-6 top-8 h-[calc(100%-40px)] w-px bg-gray-100 dark:bg-gray-800"
                ></div>

                <div class="space-y-8">
                    <div
                        v-for="(history, index) in proposalHistory"
                        :key="history.id"
                        class="relative flex gap-6 pl-3"
                    >
                        <!-- Dot -->
                        <div
                            class="relative z-10 flex size-12 shrink-0 items-center justify-center rounded-xl transition-all"
                            :class="[
                                history.is_active
                                    ? 'bg-brand-500 text-white shadow-lg shadow-brand-500/20'
                                    : 'bg-gray-100 text-gray-400 dark:bg-gray-800 dark:text-gray-500',
                            ]"
                        >
                            <span class="text-sm font-bold"
                                >#{{ proposalHistory.length - index }}</span
                            >
                        </div>

                        <!-- Content -->
                        <div
                            class="flex flex-1 flex-col gap-3 rounded-2xl bg-gray-50/50 p-5 transition-all hover:bg-gray-50 dark:bg-white/[0.02] dark:hover:bg-white/[0.04] sm:flex-row sm:items-center sm:justify-between"
                        >
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <h4
                                        class="font-bold text-gray-800 dark:text-white/90"
                                    >
                                        Proposal
                                    </h4>
                                    <Badge
                                        v-if="history.is_active"
                                        color="success"
                                        size="sm"
                                        variant="solid"
                                        >Aktif</Badge
                                    >
                                </div>
                                <div
                                    class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-gray-500 dark:text-gray-400"
                                >
                                    <span
                                        v-if="
                                            history.pengajuanMitraKp?.nama_mitra
                                        "
                                        class="flex items-center gap-1"
                                    >
                                        <v-icon
                                            name="hi-solid-office-building"
                                            scale="0.8"
                                        />
                                        {{
                                            history.pengajuanMitraKp.nama_mitra
                                        }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <v-icon
                                            name="hi-solid-calendar"
                                            scale="0.8"
                                        />
                                        {{ formatDate(history.created_at) }}
                                    </span>
                                </div>
                            </div>

                            <a
                                :href="route('pdf.proposal.view', history.id)"
                                target="_blank"
                                class="inline-flex h-9 items-center justify-center gap-2 rounded-lg border border-gray-200 bg-white px-4 text-xs font-bold text-gray-700 transition-all hover:bg-gray-50 dark:border-gray-800 dark:bg-white/[0.03] dark:text-gray-400 dark:hover:bg-gray-900"
                            >
                                <v-icon name="hi-solid-eye" scale="0.8" />
                                PDF
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div v-else class="py-12 text-center">
                <div
                    class="mx-auto mb-4 flex size-16 items-center justify-center rounded-full bg-gray-50 text-gray-300 dark:bg-gray-800 dark:text-gray-600"
                >
                    <v-icon name="hi-solid-upload" scale="2" />
                </div>
                <p class="text-gray-500 dark:text-gray-400">
                    Belum ada riwayat proposal.
                </p>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { useFormatDate } from '@/Composables/useFormatDate'
import Badge from '@/Components/Common/Badge.vue'

const { formatDateTime: formatDate } = useFormatDate()

defineProps<{
    proposalHistory?: any[]
}>()
</script>
