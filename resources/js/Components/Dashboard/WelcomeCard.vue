<template>
    <section
        class="relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-8 dark:border-gray-800 dark:bg-white/[0.03]"
    >
        <div
            class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
        >
            <div class="flex-1">
                <p
                    class="text-xs font-semibold uppercase tracking-[0.2em] text-gray-500 dark:text-gray-400"
                >
                    {{ label }}
                </p>
                <h1
                    class="mt-2 text-2xl font-semibold text-gray-900 dark:text-white sm:text-3xl"
                >
                    Selamat datang, {{ userName }} 🙌🙌
                </h1>
                <p
                    class="mt-2 max-w-2xl text-sm text-gray-600 dark:text-gray-300"
                >
                    {{ description }}
                </p>

                <div
                    v-if="highlights.length"
                    class="mt-6 flex flex-wrap items-center gap-2"
                >
                    <div
                        v-for="item in highlights"
                        :key="item.label"
                        :class="[
                            'inline-flex items-center gap-2 rounded-full border px-3 py-1 text-xs font-medium',
                            toneClassMap[item.tone ?? 'neutral'],
                        ]"
                    >
                        <span class="opacity-80">{{ item.label }}</span>
                        <span class="font-semibold">{{ item.value }}</span>
                    </div>
                </div>
            </div>

            <!-- Periode Aktif -->
            <div
                v-if="activePeriode?.label"
                class="shrink-0 flex items-center p-2"
            >
                <div
                    class="flex items-center rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-4 dark:border-emerald-800 dark:bg-emerald-500/10 shadow-sm"
                >
                    <div class="relative flex h-2 w-2">
                        <v-icon
                            name="bi-dot"
                            class="absolute -top-3.5 -left-3.5 scale-[2.5] text-emerald-500 animate-ping"
                        />
                        <v-icon
                            name="bi-dot"
                            class="absolute -top-3.5 -left-3.5 scale-[2.5] text-emerald-600 dark:text-emerald-400"
                        />
                    </div>
                    <div class="flex flex-col ml-1">
                        <span
                            class="text-[10px] font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400"
                        >
                            Periode Aktif
                        </span>
                        <span
                            class="text-sm font-bold text-gray-900 dark:text-white"
                        >
                            {{ activePeriode.label }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup lang="ts">
interface Props {
    label: string
    userName: string
    description: string
    highlights?: Array<{
        label: string
        value: string
        tone?: 'neutral' | 'info' | 'warning' | 'success' | 'danger'
    }>
    activePeriode?: {
        label: string
        status: string
        color?: 'neutral' | 'info' | 'warning' | 'success' | 'danger'
    }
}

const toneClassMap: Record<
    'neutral' | 'info' | 'warning' | 'success' | 'danger',
    string
> = {
    neutral:
        'border-gray-200 bg-gray-50 text-gray-700 dark:border-gray-700 dark:bg-gray-800/80 dark:text-gray-200',
    info: 'border-blue-light-200 bg-blue-light-50 text-blue-light-700 dark:border-blue-light-800 dark:bg-blue-light-500/10 dark:text-blue-light-300',
    warning:
        'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-800 dark:bg-warning-500/10 dark:text-warning-300',
    success:
        'border-success-200 bg-success-50 text-success-700 dark:border-success-800 dark:bg-success-500/10 dark:text-success-300',
    danger: 'border-error-200 bg-error-50 text-error-700 dark:border-error-800 dark:bg-error-500/10 dark:text-error-300',
}

withDefaults(defineProps<Props>(), {
    highlights: () => [],
})
</script>
