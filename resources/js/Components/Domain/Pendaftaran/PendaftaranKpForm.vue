<template>
    <form @submit.prevent="handleSubmit" class="space-y-5">
        <!-- Status -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4">
            <span
                class="text-sm font-medium text-gray-700 dark:text-gray-400 sm:w-40"
            >
                Status Pendaftaran
            </span>
            <div v-if="status" class="flex items-center gap-2">
                <div class="flex items-center gap-1.5 relative">
                    <StatusIcon
                        :status="status"
                        type="verification"
                        scale="1.1"
                    />
                    <span
                        class="block text-theme-sm font-bold text-gray-800 dark:text-white/90"
                    >
                        {{ getVerificationLabel(status) }}
                    </span>
                </div>
            </div>
            <span
                v-else
                class="flex items-center text-theme-sm text-brand-500 justify-start"
            >
                <v-icon name="bi-dot" class="text-brand-500" />Belum mendaftar
            </span>
        </div>

        <!-- Jumlah SKS Lulus -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4">
            <label
                class="text-sm font-medium text-gray-700 dark:text-gray-400 sm:w-40"
            >
                Jumlah SKS Lulus <span class="text-error-500">*</span>
            </label>
            <div class="flex-grow">
                <input
                    type="text"
                    class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                    placeholder="Contoh: 110"
                    v-model="form.sks_lulus"
                    :disabled="isFormDisabled"
                    required
                />
                <p
                    v-if="form.errors.sks_lulus"
                    class="mt-1 flex text-xs text-error-500"
                >
                    {{ form.errors.sks_lulus }}
                </p>
            </div>
        </div>

        <!-- Bidang / Topik KP -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4">
            <label
                class="text-sm font-medium text-gray-700 dark:text-gray-400 sm:w-40"
            >
                Bidang / Topik KP <span class="text-error-500">*</span>
            </label>
            <div class="flex-grow">
                <input
                    type="text"
                    class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                    placeholder="Contoh: Web Dev, Networking"
                    v-model="form.jenis_bidang"
                    :disabled="isFormDisabled"
                    required
                />
                <p
                    v-if="form.errors.jenis_bidang"
                    class="mt-1 flex text-xs text-error-500"
                >
                    {{ form.errors.jenis_bidang }}
                </p>
            </div>
        </div>

        <!-- Nama Mitra / Instansi -->
        <div
            class="flex flex-col sm:flex-row sm:items-start gap-1 sm:gap-4 relative z-20"
        >
            <label
                class="text-sm font-medium text-gray-700 dark:text-gray-400 sm:w-40 mt-3"
            >
                Nama Mitra / Instansi <span class="text-error-500">*</span>
            </label>
            <div class="flex-grow relative">
                <input
                    type="text"
                    class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                    placeholder="Nama lengkap perusahaan tujuan"
                    v-model="form.nama_mitra"
                    :disabled="isFormDisabled"
                    @blur="closeSuggestions"
                    @focus="
                        !isFormDisabled &&
                        form.nama_mitra &&
                        form.nama_mitra.length >= 2
                            ? (showSuggestions = true)
                            : null
                    "
                    autocomplete="off"
                    required
                />
                <div
                    v-if="isSearching"
                    class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none"
                >
                    <svg
                        class="w-5 h-5 text-brand-500 animate-spin"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                    >
                        <circle
                            class="opacity-25"
                            cx="12"
                            cy="12"
                            r="10"
                            stroke="currentColor"
                            stroke-width="4"
                        ></circle>
                        <path
                            class="opacity-75"
                            fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                        ></path>
                    </svg>
                </div>

                <!-- Suggestions Dropdown -->
                <transition
                    enter-active-class="transition duration-100 ease-out"
                    enter-from-class="transform scale-95 opacity-0"
                    enter-to-class="transform scale-100 opacity-100"
                    leave-active-class="transition duration-75 ease-in"
                    leave-from-class="transform scale-100 opacity-100"
                    leave-to-class="transform scale-95 opacity-0"
                >
                    <div
                        v-show="showSuggestions && mitraSuggestions.length > 0"
                        class="absolute z-50 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-theme-lg dark:bg-gray-900 dark:border-gray-800"
                    >
                        <ul
                            class="py-1 max-h-56 overflow-auto custom-scrollbar"
                        >
                            <li
                                v-for="(mitra, idx) in mitraSuggestions"
                                :key="idx"
                                @mousedown.prevent="selectMitra(mitra)"
                                class="px-4 py-2 cursor-pointer hover:bg-gray-50 dark:hover:bg-white/[0.03] transition-colors"
                            >
                                <div
                                    class="text-sm font-medium text-gray-800 dark:text-white/90"
                                >
                                    {{ mitra.nama_mitra }}
                                </div>
                                <div
                                    class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 truncate flex items-center gap-1.5"
                                >
                                    <svg
                                        width="12"
                                        height="12"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"
                                        ></path>
                                        <circle cx="12" cy="10" r="3"></circle>
                                    </svg>
                                    {{
                                        mitra.alamat_mitra ||
                                        'Alamat tidak tersedia'
                                    }}
                                </div>
                            </li>
                        </ul>
                    </div>
                </transition>
            </div>
            <p
                v-if="form.errors.nama_mitra"
                class="mt-1 flex text-xs text-error-500 sm:ml-44"
            >
                {{ form.errors.nama_mitra }}
            </p>
        </div>

        <!-- Alamat Mitra -->
        <div
            class="flex flex-col sm:flex-row sm:items-start gap-1 sm:gap-4 relative z-10"
        >
            <label
                class="text-sm font-medium text-gray-700 dark:text-gray-400 sm:w-40 mt-3"
            >
                Alamat Lengkap Mitra <span class="text-error-500">*</span>
            </label>
            <div class="flex-grow">
                <textarea
                    class="dark:bg-dark-900 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                    rows="3"
                    placeholder="Alamat lengkap lokasi KP..."
                    v-model="form.alamat_mitra"
                    :disabled="isFormDisabled"
                    required
                ></textarea>
                <p
                    v-if="form.errors.alamat_mitra"
                    class="mt-1 flex text-xs text-error-500"
                >
                    {{ form.errors.alamat_mitra }}
                </p>
            </div>
        </div>

        <!-- Tombol Submit -->
        <div class="flex justify-end pt-3">
            <button
                v-if="showSubmitButton"
                type="submit"
                class="flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-white transition-colors rounded-lg bg-brand-500 hover:bg-brand-600 disabled:opacity-60 disabled:cursor-not-allowed shadow-sm"
                :disabled="
                    isFormDisabled || isSubmitDisabled || form.processing
                "
            >
                <svg
                    v-if="form.processing"
                    class="w-4 h-4 animate-spin text-white"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                >
                    <circle
                        class="opacity-25"
                        cx="12"
                        cy="12"
                        r="10"
                        stroke="currentColor"
                        stroke-width="4"
                    ></circle>
                    <path
                        class="opacity-75"
                        fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                    ></path>
                </svg>
                <svg
                    v-else
                    width="18"
                    height="18"
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <path
                        d="M22 2L11 13"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                    <path
                        d="M22 2L15 22L11 13L2 9L22 2Z"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>
                {{ submitButtonText }}
            </button>
        </div>
    </form>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue'
import axios from 'axios'
import { getVerificationLabel } from '@/Composables/useStatusHelpers'
import StatusIcon from '@/Components/Common/StatusIcon.vue'

interface Props {
    form: any
    status: string | null
    isFormDisabled: boolean
    submitButtonText: string
    showSubmitButton: boolean
    isSubmitDisabled?: boolean
}

const props = defineProps<Props>()
const emit = defineEmits(['submit'])

const handleSubmit = () => {
    emit('submit')
}

const mitraSuggestions = ref<
    Array<{ nama_mitra: string; alamat_mitra: string }>
>([])
const showSuggestions = ref(false)
const isSearching = ref(false)
const searchTimeout = ref<number | null>(null)

watch(
    () => props.form.nama_mitra,
    newValue => {
        if (props.isFormDisabled) return

        if (!newValue || newValue.length < 2) {
            mitraSuggestions.value = []
            showSuggestions.value = false
            return
        }

        if (searchTimeout.value) clearTimeout(searchTimeout.value)

        searchTimeout.value = setTimeout(async () => {
            isSearching.value = true
            try {
                const response = await axios.get(
                    route('kp.pendaftaran.search-mitra'),
                    { params: { q: newValue } },
                )

                if (response.data && response.data.length > 0) {
                    const isExactMatch =
                        response.data.length === 1 &&
                        response.data[0].nama_mitra === newValue

                    if (!isExactMatch) {
                        mitraSuggestions.value = response.data
                        showSuggestions.value = true
                    } else {
                        showSuggestions.value = false
                    }
                } else {
                    mitraSuggestions.value = []
                    showSuggestions.value = false
                }
            } catch (error) {
                console.error('Gagal mengambil data mitra:', error)
                mitraSuggestions.value = []
            } finally {
                isSearching.value = false
            }
        }, 300) as unknown as number
    },
)

const selectMitra = (mitra: { nama_mitra: string; alamat_mitra: string }) => {
    props.form.nama_mitra = mitra.nama_mitra
    if (mitra.alamat_mitra) {
        props.form.alamat_mitra = mitra.alamat_mitra
    }
    showSuggestions.value = false
}

const closeSuggestions = () => {
    setTimeout(() => {
        showSuggestions.value = false
    }, 200)
}
</script>

<style scoped>
/* Transbar scrollbar customizer specific for dropdowns */
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: #cbd5e1;
    border-radius: 20px;
}
.dark .custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: #475569;
}
</style>
