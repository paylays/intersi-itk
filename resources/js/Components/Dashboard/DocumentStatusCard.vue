<template>
    <div
        class="rounded-2xl border border-gray-200 bg-white p-8 dark:border-gray-800 dark:bg-white/[0.03]"
    >
        <div
            class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                    Overview Pengajuan
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Status terkini tahapan administrasi Kerja Praktik Anda
                </p>
            </div>
        </div>

        <div
            class="grid rounded-2xl border border-gray-200 bg-white md:grid-cols-3 dark:border-gray-800 dark:bg-gray-900 overflow-hidden"
        >
            <template v-for="(item, index) in items" :key="item.key">
                <div
                    :class="[
                        'relative px-6 py-8 transition-all duration-300 hover:bg-gray-50/50 dark:hover:bg-white/[0.02] overflow-hidden',
                        index !== items.length - 1
                            ? 'border-b md:border-b-0 md:border-r border-gray-200 dark:border-gray-800'
                            : '',
                    ]"
                >
                    <!-- Background Icon (Watermark) -->
                    <div
                        class="absolute -bottom-6 -right-6 opacity-[0.1] dark:opacity-[0.15] pointer-events-none transform rotate-12"
                    >
                        <v-icon
                            :name="item.bgIcon"
                            scale="10"
                            :class="item.textColor"
                        />
                    </div>

                    <!-- Action Link -->
                    <Link
                        :href="route(item.routeName)"
                        class="absolute top-8 right-4 z-20 p-2 rounded-xl text-gray-400 hover:text-gray-900 hover:bg-gray-100 dark:hover:text-white dark:hover:bg-gray-800 transition-all duration-300"
                        title="Buka Halaman"
                    >
                        <v-icon name="hi-solid-chevron-right" scale="0.8" />
                    </Link>

                    <div class="relative z-10">
                        <div class="flex items-center gap-3 mb-8">
                            <div
                                :class="[
                                    'flex size-10 items-center justify-center rounded-xl',
                                    item.bgColor,
                                ]"
                            >
                                <v-icon
                                    :name="item.icon"
                                    :class="item.textColor"
                                    scale="1.2"
                                />
                            </div>
                            <span
                                class="text-sm font-bold text-gray-800 dark:text-white/90 uppercase tracking-wider"
                            >
                                {{ item.title }}
                            </span>
                        </div>

                        <!-- Vertical Timeline -->
                        <div class="space-y-0 flex flex-col pl-1">
                            <template
                                v-for="(step, stepIdx) in getSteps(item.key)"
                                :key="stepIdx"
                            >
                                <div class="flex gap-4">
                                    <div class="flex flex-col items-center">
                                        <div
                                            :class="[
                                                'size-8 rounded-full border-2 transition-all duration-500 z-10 flex items-center justify-center',
                                                step.state === 'completed' ||
                                                step.state === 'current'
                                                    ? [
                                                          item.dotColor,
                                                          item.ringColor,
                                                      ]
                                                    : step.state === 'error'
                                                      ? 'bg-error-500 border-error-200 dark:border-error-500/30'
                                                      : [
                                                            item.mutedDotColor,
                                                            item.mutedRingColor,
                                                        ],
                                                step.state === 'current'
                                                    ? 'animate-pulse'
                                                    : '',
                                            ]"
                                        >
                                            <v-icon
                                                v-if="
                                                    step.state === 'completed'
                                                "
                                                name="hi-solid-check"
                                                scale="0.8"
                                                class="text-white"
                                            />
                                        </div>
                                        <div
                                            v-if="stepIdx < 2"
                                            :class="[
                                                'w-0.5 h-6 my-0.5 transition-colors duration-500',
                                                step.state === 'completed' ||
                                                (step.state === 'current' &&
                                                    stepIdx === 0)
                                                    ? item.dotColor
                                                    : item.mutedDotColor,
                                            ]"
                                        ></div>
                                    </div>
                                    <div class="pt-0 mt-0.5">
                                        <span
                                            :class="[
                                                'text-xs transition-colors duration-300',
                                                step.state !== 'pending'
                                                    ? [
                                                          item.textColor,
                                                          'font-semibold',
                                                      ]
                                                    : [
                                                          item.mutedTextColor,
                                                          'font-medium',
                                                      ],
                                            ]"
                                        >
                                            {{ step.label }}
                                        </span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Link } from '@inertiajs/vue3'

interface Props {
    documentStatuses: Record<
        string,
        {
            title: string
            label: string
            color: string
            icon: string
        }
    >
}

const props = defineProps<Props>()

const items = [
    {
        key: 'pendaftaran',
        title: 'Pendaftaran KP',
        routeName: 'kp.pendaftaran.index',
        icon: 'hi-solid-document-text',
        bgIcon: 'hi-solid-document-text',
        bgColor: 'bg-brand-50 dark:bg-brand-500/10',
        textColor: 'text-brand-600 dark:text-brand-400',
        dotColor: 'bg-brand-600 dark:bg-brand-500',
        ringColor: 'border-brand-200 dark:border-brand-500/30',
        mutedTextColor: 'text-brand-300 dark:text-brand-500/40',
        mutedDotColor: 'bg-brand-100 dark:bg-brand-500/10',
        mutedRingColor: 'border-brand-50 dark:border-brand-500/5',
    },
    {
        key: 'surat',
        title: 'Surat Permohonan',
        routeName: 'kp.surat.permohonan.index',
        icon: 'hi-solid-mail',
        bgIcon: 'hi-solid-mail',
        bgColor: 'bg-warning-50 dark:bg-warning-500/10',
        textColor: 'text-warning-600 dark:text-warning-400',
        dotColor: 'bg-warning-600 dark:bg-warning-500',
        ringColor: 'border-warning-200 dark:border-warning-500/30',
        mutedTextColor: 'text-warning-300 dark:text-warning-500/40',
        mutedDotColor: 'bg-warning-100 dark:bg-warning-500/20',
        mutedRingColor: 'border-warning-50 dark:border-warning-500/10',
    },
    {
        key: 'seminar',
        title: 'Semhas KP',
        routeName: 'pendaftaran-seminar-hasil-kp.index',
        icon: 'hi-solid-presentation-chart-bar',
        bgIcon: 'hi-solid-presentation-chart-bar',
        bgColor: 'bg-purple-50 dark:bg-purple-500/10',
        textColor: 'text-purple-600 dark:text-purple-400',
        dotColor: 'bg-purple-600 dark:bg-purple-500',
        ringColor: 'border-purple-200 dark:border-purple-500/30',
        mutedTextColor: 'text-purple-300 dark:text-purple-500/40',
        mutedDotColor: 'bg-purple-100 dark:bg-purple-500/20',
        mutedRingColor: 'border-purple-50 dark:border-purple-500/10',
    },
]

const getSteps = (key: string) => {
    const statusData = props.documentStatuses[key]
    if (!statusData) return []

    const color = statusData.color // secondary, warning, success, danger

    // Step logic mapping
    let currentStep = 0 // 0: Belum, 1: Menunggu, 2: Lolos

    if (color === 'success') {
        currentStep = 2
    } else if (color === 'warning' || color === 'danger' || color === 'info') {
        currentStep = 1
    } else {
        currentStep = 0
    }

    return [
        {
            label: 'Belum mendaftar',
            state: currentStep >= 0 ? 'completed' : 'pending',
        },
        {
            label: 'Menunggu verifikasi',
            state:
                currentStep > 1
                    ? 'completed'
                    : currentStep === 1
                      ? color === 'danger'
                          ? 'error'
                          : 'current'
                      : 'pending',
        },
        {
            label: 'Lolos verifikasi',
            state: currentStep === 2 ? 'completed' : 'pending',
        },
    ]
}
</script>
