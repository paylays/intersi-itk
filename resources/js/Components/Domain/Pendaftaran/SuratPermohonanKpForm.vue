<template>
    <form @submit.prevent="handleSubmit" class="space-y-5">
        <input type="hidden" v-model="form.nama_mitra" />
        <input type="hidden" v-model="form.alamat_mitra" />

        <!-- Status -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4">
            <span
                class="text-sm font-medium text-gray-700 dark:text-gray-400 sm:w-60"
            >
                Status Pengajuan
            </span>
            <div v-if="status" class="flex items-center gap-2">
                <div class="flex items-center gap-1.5 relative">
                    <StatusIcon :status="status" type="surat" scale="1.1" />
                    <span
                        class="block text-theme-sm font-bold text-gray-800 dark:text-white/90"
                    >
                        {{ getSuratLabel(status) }}
                    </span>
                </div>
            </div>
            <span
                v-else
                class="flex items-center text-theme-sm text-brand-500 justify-start"
            >
                <v-icon name="bi-dot" class="text-brand-500" />Belum mengajukan
            </span>
        </div>

        <!-- Nama Mitra -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4">
            <span
                class="text-sm font-medium text-gray-700 dark:text-gray-400 sm:w-60"
            >
                Nama Mitra
            </span>
            <div class="flex items-center gap-2">
                <div class="flex items-center gap-1.5 relative">
                    <span
                        class="block text-theme-sm text-gray-800 dark:text-white/90"
                    >
                        {{ namaMitra || form.nama_mitra || '-' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Alamat Mitra -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4">
            <span
                class="text-sm font-medium text-gray-700 dark:text-gray-400 sm:w-60"
            >
                Alamat Mitra
            </span>
            <div class="flex items-center gap-2">
                <div class="flex items-center gap-1.5 relative">
                    <span
                        class="block text-theme-sm text-gray-800 dark:text-white/90"
                    >
                        {{ alamatMitra || form.alamat_mitra || '-' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="w-full">
            <h4
                class="pb-4 text-base font-medium text-gray-800 border-b border-gray-200 dark:border-gray-800 dark:text-white/90"
            >
                Data Pendukung
            </h4>
        </div>

        <!-- Form KP-001 -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4">
            <label
                class="text-sm font-medium text-gray-700 dark:text-gray-400 sm:w-60"
            >
                Form KP-001 <span class="text-error-500">*</span>
            </label>
            <div class="flex-grow">
                <a
                    v-if="isLembarAvailable"
                    :href="
                        isFormDisabled && suratId && fileViewUrl
                            ? fileViewUrl('form_kp001', suratId)
                            : route('pdf.view.form-kp001')
                    "
                    target="_blank"
                    class="flex items-center gap-1.5 text-theme-sm text-error-500 dark:text-white/90 hover:underline w-fit"
                >
                    <v-icon
                        name="bi-file-earmark-pdf-fill"
                        class="text-error-500"
                    />
                    Form KP-001
                </a>

                <span
                    v-else
                    class="flex items-center gap-1.5 text-theme-sm text-gray-400 w-fit mt-1"
                    style="cursor: not-allowed"
                >
                    <v-icon name="bi-file-earmark-pdf" class="text-gray-400" />
                    Form KP-001
                </span>
            </div>
        </div>

        <!-- Transkrip Nilai -->
        <FileUploadRow
            label="Transkrip Nilai (PDF)"
            file-label="Transkrip Nilai"
            required
            :error="form.errors.transkrip_nilai"
            :form-file="form.transkrip_nilai"
            :is-disabled="isFormDisabled"
            :file-view-url="
                fileViewUrl ? fileViewUrl('transkrip', suratId) : null
            "
            :file-id="suratId"
            input-id="file-transkrip-nilai"
            @change="file => (form.transkrip_nilai = file)"
            @trigger="triggerFileInput"
        />

        <!-- Proposal KP -->
        <FileUploadRow
            label="Proposal KP (PDF)"
            file-label="Proposal KP"
            required
            :error="form.errors.proposal_kp"
            :form-file="form.proposal_kp"
            :is-disabled="isFormDisabled"
            :file-view-url="
                fileViewUrl ? fileViewUrl('proposal', suratId) : null
            "
            :file-id="suratId"
            input-id="file-proposal-kp"
            @change="file => (form.proposal_kp = file)"
            @trigger="triggerFileInput"
        />

        <!-- Screenshot Persetujuan Mitra -->
        <FileUploadRow
            label="Screenshot Persetujuan Mitra"
            :error="form.errors.screenshot_persetujuan_mitra"
            :form-file="form.screenshot_persetujuan_mitra"
            :is-disabled="isFormDisabled"
            :file-view-url="
                fileViewUrl && screenshotPersetujuanMitraAvailable
                    ? fileViewUrl('screenshot', suratId)
                    : null
            "
            :file-id="suratId"
            input-id="file-screenshot-persetujuan-mitra"
            @change="file => (form.screenshot_persetujuan_mitra = file)"
            @trigger="triggerFileInput"
        />

        <!-- Surat Pengunduran Diri -->
        <FileUploadRow
            label="Surat Pengunduran Diri"
            :error="form.errors.surat_pengunduran_diri"
            :form-file="form.surat_pengunduran_diri"
            :is-disabled="isFormDisabled"
            :file-view-url="
                fileViewUrl && suratPengunduranDiriAvailable
                    ? fileViewUrl('surat-pengunduran-diri', suratId)
                    : null
            "
            :file-id="suratId"
            input-id="file-surat-pengunduran-diri"
            @change="file => (form.surat_pengunduran_diri = file)"
            @trigger="triggerFileInput"
        />

        <!-- ========== SECTION 3: ALERT CATATAN ========== -->
        <div class="my-6">
            <Alert
                variant="info"
                title="Catatan Pengajuan"
                message="Pastikan semua dokumen wajib sudah lengkap sebelum mengajukan. Pengajuan akan diverifikasi selama 1-3 hari kerja"
            />
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end pt-3">
            <button
                v-if="showSubmitButton"
                type="submit"
                class="flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-white transition-colors rounded-lg bg-brand-500 hover:bg-brand-600 disabled:opacity-60 disabled:cursor-not-allowed shadow-sm"
                :disabled="
                    isFormDisabled ||
                    form.processing ||
                    isSubmitDisabled ||
                    !isLembarAvailable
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
import { getSuratLabel } from '@/Composables/useStatusHelpers'
import StatusIcon from '@/Components/Common/StatusIcon.vue'
import Alert from '@/Components/Common/Alert.vue'
import FileUploadRow from '@/Components/Domain/Pendaftaran/FileUploadRow.vue'

interface Props {
    form: any
    status?: string | null
    isFormDisabled: boolean
    submitButtonText: string
    showSubmitButton: boolean
    isSubmitDisabled?: boolean
    isLembarAvailable: boolean
    namaMitra?: string
    alamatMitra?: string
    fileViewUrl?: (type: string, suratId?: number) => string
    suratId?: number
    screenshotPersetujuanMitraAvailable?: boolean
    suratPengunduranDiriAvailable?: boolean
}

const props = defineProps<Props>()
const emit = defineEmits(['submit'])

const handleSubmit = () => {
    emit('submit')
}

const triggerFileInput = (refName: string) => {
    const el = document.getElementById(refName) as HTMLInputElement | null
    if (el) el.click()
}
</script>
