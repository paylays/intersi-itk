<template>
    <div class="space-y-6">
        <div>
            <label
                for="status"
                class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400"
            >
                Status Katalog
            </label>
            <div class="relative">
                <select
                    id="status"
                    v-model="form.status"
                    class="dark:bg-dark-900 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800 transition-all"
                    :class="{
                        'border-red-500 focus:border-red-500 focus:ring-red-500/10':
                            form.errors.status,
                    }"
                >
                    <option value="" disabled>Pilih Status</option>
                    <option
                        v-for="status in statusOptions"
                        :key="status.value"
                        :value="status.value"
                    >
                        {{ status.label }}
                    </option>
                </select>
                <span
                    class="absolute z-30 text-gray-500 -translate-y-1/2 pointer-events-none right-4 top-1/2 dark:text-gray-400"
                >
                    <svg
                        class="stroke-current"
                        width="20"
                        height="20"
                        viewBox="0 0 20 20"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </span>
            </div>
            <p v-if="form.errors.status" class="mt-1 text-xs text-red-500">
                {{ form.errors.status }}
            </p>
        </div>
    </div>
</template>

<script setup lang="ts">
defineProps<{
    form: any
    statusOptions: Array<{ value: string; label: string }>
}>()
</script>
