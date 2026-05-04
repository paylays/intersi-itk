<template>
    <form @submit.prevent="handleSubmit" class="space-y-6">
        <!-- Alert PL -->
        <div class="pb-2">
            <Alert
                variant="warning"
                title="Penting"
                message="Pastikan Anda sudah mengisi data pembimbing lapangan terlebih dahulu."
                :show-link="true"
                :link-href="route('kp.penilaian.pembimbing-lapangan.index')"
                link-text="Klik di sini untuk isi data"
            />
        </div>

        <!-- Status -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4">
            <span
                class="text-sm font-medium text-gray-700 dark:text-gray-400 sm:w-60"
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

        <!-- Judul KP -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4">
            <label
                class="text-sm font-medium text-gray-700 dark:text-gray-400 sm:w-60"
            >
                Judul Kerja Praktik <span class="text-error-500">*</span>
            </label>
            <div class="flex-grow">
                <input
                    type="text"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-400 dark:focus:border-brand-500"
                    :class="{ 'border-error-500': form.errors.judul_kp }"
                    v-model="form.judul_kp"
                    :disabled="isFormDisabled"
                    placeholder="Masukkan judul KP"
                />
                <p
                    v-if="form.errors.judul_kp"
                    class="mt-1 text-xs text-error-500"
                >
                    {{ form.errors.judul_kp }}
                </p>
            </div>
        </div>

        <!-- Nilai Laporan -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4">
            <label
                class="text-sm font-medium text-gray-700 dark:text-gray-400 sm:w-60"
            >
                Nilai Laporan KP <span class="text-error-500">*</span>
            </label>
            <div class="flex-grow">
                <input
                    type="text"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-400 dark:focus:border-brand-500"
                    :class="{
                        'border-error-500': form.errors.nilai_laporan_kp,
                    }"
                    v-model="form.nilai_laporan_kp"
                    :disabled="isFormDisabled"
                    placeholder="0 - 100"
                />
                <p
                    v-if="form.errors.nilai_laporan_kp"
                    class="mt-1 text-xs text-error-500"
                >
                    {{ form.errors.nilai_laporan_kp }}
                </p>
            </div>
        </div>

        <!-- Nilai Kinerja -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4">
            <label
                class="text-sm font-medium text-gray-700 dark:text-gray-400 sm:w-60"
            >
                Nilai Kinerja <span class="text-error-500">*</span>
            </label>
            <div class="flex-grow">
                <input
                    type="text"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs transition-colors placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-400 dark:focus:border-brand-500"
                    :class="{ 'border-error-500': form.errors.nilai_kinerja }"
                    v-model="form.nilai_kinerja"
                    :disabled="isFormDisabled"
                    placeholder="0 - 100"
                />
                <p
                    v-if="form.errors.nilai_kinerja"
                    class="mt-1 text-xs text-error-500"
                >
                    {{ form.errors.nilai_kinerja }}
                </p>
            </div>
        </div>

        <div class="w-full">
            <h4
                class="pb-4 text-base font-medium text-gray-800 border-b border-gray-200 dark:border-gray-800 dark:text-white/90"
            >
                Dokumen Pendukung
            </h4>
        </div>

        <!-- File Laporan KP -->
        <FileUploadRow
            label="File Laporan KP (PDF)"
            file-label="File Laporan KP"
            required
            :error="form.errors.file_laporan_kp"
            :form-file="form.file_laporan_kp"
            :is-disabled="isFormDisabled"
            :file-view-url="
                fileViewUrl ? fileViewUrl('laporan', seminarId) : null
            "
            :file-id="seminarId"
            input-id="file-laporan-kp"
            @change="file => (form.file_laporan_kp = file)"
            @trigger="triggerFileInput"
        />

        <!-- Form KP-002 -->
        <FileUploadRow
            label="Form KP-002 (PDF)"
            file-label="Form KP-002"
            required
            template-url="/templates/form_kp002.docx"
            :error="form.errors.form_kp002"
            :form-file="form.form_kp002"
            :is-disabled="isFormDisabled"
            :file-view-url="
                fileViewUrl ? fileViewUrl('form_kp002', seminarId) : null
            "
            :file-id="seminarId"
            input-id="file-form-kp002"
            @change="file => (form.form_kp002 = file)"
            @trigger="triggerFileInput"
        />

        <!-- Form KP-003 -->
        <FileUploadRow
            label="Form KP-003 (PDF)"
            file-label="Form KP-003"
            required
            :error="form.errors.form_kp003"
            :form-file="form.form_kp003"
            :is-disabled="isFormDisabled"
            :file-view-url="
                fileViewUrl ? fileViewUrl('form_kp003', seminarId) : null
            "
            :file-id="seminarId"
            input-id="file-form-kp003"
            @change="file => (form.form_kp003 = file)"
            @trigger="triggerFileInput"
        />

        <!-- Form KP-004 -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4">
            <label
                class="text-sm font-medium text-gray-700 dark:text-gray-400 sm:w-60"
            >
                Form KP-004 (PDF) <span class="text-error-500">*</span>
            </label>
            <div class="flex-grow">
                <div class="flex items-center gap-2 mt-2 text-theme-sm">
                    <a
                        v-if="isFormKp004Available"
                        :href="
                            isFormDisabled && seminarId && fileViewUrl
                                ? fileViewUrl('form_kp004', seminarId)
                                : route('pdf.view.form-kp004')
                        "
                        target="_blank"
                        class="flex items-center gap-1.5 text-error-500 hover:underline w-fit"
                    >
                        <v-icon name="bi-file-earmark-pdf-fill" />
                        Form KP-004
                    </a>

                    <span
                        v-else
                        class="flex items-center gap-1.5 text-gray-400 w-fit"
                        style="cursor: not-allowed"
                    >
                        <v-icon
                            name="bi-file-earmark-pdf"
                            class="text-gray-400"
                        />
                        Form KP-004
                    </span>
                </div>
            </div>
        </div>

        <!-- Form KP-007 -->
        <FileUploadRow
            label="Form KP-007 (PDF)"
            file-label="Form KP-007"
            required
            :template-url="
                seminarId && isFormDisabled && fileViewUrl
                    ? fileViewUrl('form_kp007', seminarId)
                    : route('pdf.view.form-kp007')
            "
            :error="form.errors.form_kp007"
            :form-file="form.form_kp007"
            :is-disabled="isFormDisabled"
            :file-view-url="
                fileViewUrl ? fileViewUrl('form_kp007', seminarId) : null
            "
            :file-id="seminarId"
            input-id="file-form-kp007"
            @change="file => (form.form_kp007 = file)"
            @trigger="triggerFileInput"
        />

        <!-- Surat Publikasi -->
        <FileUploadRow
            label="Surat Publikasi (PDF)"
            file-label="Surat Publikasi"
            required
            template-url="/templates/surat_pernyataan_publikasi.docx"
            :error="form.errors.surat_publikasi"
            :form-file="form.surat_publikasi"
            :is-disabled="isFormDisabled"
            :file-view-url="
                fileViewUrl ? fileViewUrl('surat_publikasi', seminarId) : null
            "
            :file-id="seminarId"
            input-id="file-surat-publikasi"
            @change="file => (form.surat_publikasi = file)"
            @trigger="triggerFileInput"
        />

        <!-- Surat Orisinalitas -->
        <FileUploadRow
            label="Surat Orisinalitas (PDF)"
            file-label="Surat Orisinalitas"
            required
            template-url="/templates/surat_pernyataan_orisinalitas.docx"
            :error="form.errors.surat_orisinalitas"
            :form-file="form.surat_orisinalitas"
            :is-disabled="isFormDisabled"
            :file-view-url="
                fileViewUrl
                    ? fileViewUrl('surat_orisinalitas', seminarId)
                    : null
            "
            :file-id="seminarId"
            input-id="file-surat-orisinalitas"
            @change="file => (form.surat_orisinalitas = file)"
            @trigger="triggerFileInput"
        />

        <!-- Surat Selesai KP -->
        <FileUploadRow
            label="Surat Selesai KP (PDF)"
            file-label="Surat Selesai KP"
            :error="form.errors.surat_selesai_kp"
            :form-file="form.surat_selesai_kp"
            :is-disabled="isFormDisabled"
            :file-view-url="
                suratSelesaiKpAvailable && fileViewUrl
                    ? fileViewUrl('surat_selesai', seminarId)
                    : null
            "
            :file-id="seminarId"
            input-id="file-surat-selesai-kp"
            @change="file => (form.surat_selesai_kp = file)"
            @trigger="triggerFileInput"
        />

        <!-- Sertifikat Selesai KP -->
        <FileUploadRow
            label="Sertifikat Selesai KP (PDF)"
            file-label="Sertifikat Selesai KP"
            :error="form.errors.sertifikat_selesai_kp"
            :form-file="form.sertifikat_selesai_kp"
            :is-disabled="isFormDisabled"
            :file-view-url="
                sertifikatSelesaiKpAvailable && fileViewUrl
                    ? fileViewUrl('sertifikat_selesai', seminarId)
                    : null
            "
            :file-id="seminarId"
            input-id="file-sertifikat-selesai-kp"
            @change="file => (form.sertifikat_selesai_kp = file)"
            @trigger="triggerFileInput"
        />

        <!-- Alert Catatan -->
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
                    isFormDisabled || form.processing || isSubmitDisabled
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
import { Link } from '@inertiajs/vue3'
import StatusIcon from '@/Components/Common/StatusIcon.vue'
import Alert from '@/Components/Common/Alert.vue'
import FileUploadRow from '@/Components/Domain/Pendaftaran/FileUploadRow.vue'
import { getVerificationLabel } from '@/Composables/useStatusHelpers'

interface Props {
    form: any
    status?: string | null
    isFormDisabled: boolean
    submitButtonText: string
    showSubmitButton: boolean
    isSubmitDisabled?: boolean
    isFormKp004Available: boolean
    fileViewUrl?: (type: string, seminarId?: number) => string
    seminarId?: number
    suratSelesaiKpAvailable?: boolean
    sertifikatSelesaiKpAvailable?: boolean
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
