<template>
    <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4">
        <label
            class="text-sm font-medium text-gray-700 dark:text-gray-400 sm:w-60"
        >
            {{ label }} <span v-if="required" class="text-error-500">*</span>
        </label>
        <div class="flex-grow">
            <template v-if="!isDisabled">
                <div
                    v-if="fileViewUrl && fileId"
                    class="flex items-center gap-2 mt-2 text-theme-sm"
                >
                    <a
                        v-if="formFile"
                        class="text-error-500 flex items-center gap-1.5"
                        style="cursor: default"
                    >
                        <v-icon name="bi-file-earmark-pdf-fill" />
                        <span class="text-gray-800 dark:text-white/90">{{
                            formFile.name
                        }}</span>
                    </a>
                    <a
                        v-else
                        :href="fileViewUrl"
                        target="_blank"
                        class="text-error-500 flex items-center gap-1.5 hover:underline"
                    >
                        <v-icon name="bi-file-earmark-pdf-fill" />
                        <span>{{ fileLabel ?? label }}</span>
                    </a>

                    <button
                        type="button"
                        class="text-gray-500 hover:text-brand-500 dark:text-gray-400 dark:hover:text-brand-400 transition-colors"
                        title="Ganti file"
                        @click="$emit('trigger', inputId)"
                    >
                        <v-icon name="fa-regular-edit" />
                    </button>

                    <a
                        v-if="templateUrl"
                        :href="templateUrl"
                        target="_blank"
                        class="text-xs text-brand-500 hover:underline ml-auto"
                    >
                        Template
                    </a>
                </div>
                <div v-else class="space-y-2">
                    <input
                        :id="inputId"
                        type="file"
                        class="focus:border-ring-brand-300 h-11 w-full overflow-hidden rounded-lg border border-gray-300 bg-transparent text-sm text-gray-500 shadow-theme-xs transition-colors file:mr-5 file:border-collapse file:cursor-pointer file:rounded-l-lg file:border-0 file:border-r file:border-solid file:border-gray-200 file:bg-gray-50 file:py-3 file:pl-3.5 file:pr-3 file:text-sm file:text-gray-700 placeholder:text-gray-400 hover:file:bg-gray-100 focus:outline-hidden focus:file:ring-brand-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-400 dark:text-white/90 dark:file:border-gray-800 dark:file:bg-white/[0.03] dark:file:text-gray-400 dark:placeholder:text-gray-400"
                        :class="{ 'border-error-500': error }"
                        @change="(e: any) => $emit('change', e.target.files[0])"
                        accept="application/pdf"
                    />
                    <div v-if="templateUrl" class="flex justify-end">
                        <a
                            :href="templateUrl"
                            target="_blank"
                            class="text-xs text-brand-500 hover:underline"
                        >
                            Template
                        </a>
                    </div>
                </div>
            </template>
            <template v-else>
                <div class="flex items-center gap-2 mt-2 text-theme-sm">
                    <a
                        v-if="fileViewUrl && fileId"
                        :href="fileViewUrl"
                        target="_blank"
                        class="text-error-500 flex items-center gap-1.5 hover:underline"
                    >
                        <v-icon name="bi-file-earmark-pdf-fill" />
                        <span>{{ fileLabel ?? label }}</span>
                    </a>
                    <span
                        v-else
                        class="text-gray-400 flex items-center gap-1.5"
                        style="cursor: not-allowed"
                    >
                        <v-icon
                            name="bi-file-earmark-pdf"
                            class="text-gray-400"
                        />
                        <span>{{ fileLabel ?? label }}</span>
                    </span>

                    <a
                        v-if="templateUrl"
                        :href="templateUrl"
                        target="_blank"
                        class="text-xs text-brand-500 hover:underline ml-auto"
                    >
                        Template
                    </a>
                </div>
            </template>
            <p v-if="error" class="mt-1 flex text-xs text-error-500">
                {{ error }}
            </p>
        </div>

        <!-- Hidden actual input for trigger pattern -->
        <input
            v-if="!isDisabled && fileViewUrl && fileId"
            :id="inputId"
            type="file"
            class="hidden"
            @change="
                (e: any) => {
                    if (e.target.files?.length)
                        $emit('change', e.target.files[0])
                }
            "
            accept="application/pdf"
        />
    </div>
</template>

<script setup lang="ts">
interface Props {
    label: string
    fileLabel?: string
    inputId: string
    error?: string
    formFile?: any
    isDisabled: boolean
    fileViewUrl?: string | null
    fileId?: number | null
    required?: boolean
    templateUrl?: string | null
}

defineProps<Props>()
defineEmits(['change', 'trigger'])
</script>
