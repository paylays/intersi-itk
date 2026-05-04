<template>
    <div
        class="p-5 mb-6 border border-gray-200 rounded-2xl dark:border-gray-800 lg:p-6"
    >
        <div
            class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between"
        >
            <div class="w-full">
                <h4
                    class="text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-6"
                >
                    Tanda Tangan Digital <span class="text-error-600">*</span>
                </h4>

                <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
                    Format PNG
                </p>

                <div
                    class="relative flex flex-col items-center justify-center p-8 border-2 border-dashed border-gray-200 rounded-xl dark:border-gray-800"
                    :class="{
                        'bg-gray-50 dark:bg-white/[0.03]': !userSignatureUrl,
                    }"
                >
                    <img
                        v-if="userSignatureUrl"
                        :src="userSignatureUrl"
                        class="max-h-24 object-contain drop-shadow-sm"
                        alt="Signature"
                    />
                    <div v-else class="text-center">
                        <svg
                            class="mx-auto text-gray-400 size-10 mb-2"
                            stroke="currentColor"
                            fill="none"
                            viewBox="0 0 48 48"
                            aria-hidden="true"
                        >
                            <path
                                d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Belum ada tanda tangan
                        </p>
                    </div>

                    <label class="absolute inset-0 cursor-pointer">
                        <input
                            type="file"
                            class="hidden"
                            accept="image/png"
                            @change="$emit('signatureUpload', $event)"
                        />
                    </label>
                </div>

                <div class="mt-4 flex items-center gap-2">
                    <span
                        class="text-[10px] text-warning-600 bg-warning-50 px-2 py-0.5 rounded-full dark:bg-warning-500/10 dark:text-orange-400 font-medium"
                    >
                        Saran: Gunakan Background Transparan
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
defineProps({
    userSignatureUrl: { type: String, default: null },
})

defineEmits(['signatureUpload'])
</script>
