<template>
    <div class="space-y-6">
        <!-- Nama Lengkap -->
        <div class="flex flex-col gap-2">
            <label class="text-sm font-bold text-gray-700 dark:text-gray-400">
                Nama Lengkap <span class="text-error-500">*</span>
            </label>
            <input
                v-model="form.nama"
                type="text"
                placeholder="Nama lengkap mahasiswa..."
                class="dark:bg-dark-900 h-12 w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-sm text-gray-800 outline-none transition-all focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900/50 dark:text-white/90 dark:focus:border-brand-800"
                :class="{ 'border-error-500 focus:border-error-500 focus:ring-error-500/10': form.errors.nama }"
            />
            <p v-if="form.errors.nama" class="mt-1 text-xs font-medium text-error-500">
                {{ form.errors.nama }}
            </p>
        </div>

        <!-- NIM -->
        <div class="flex flex-col gap-2">
            <label class="text-sm font-bold text-gray-700 dark:text-gray-400">
                NIM <span class="text-error-500">*</span>
            </label>
            <input
                v-model="form.nim"
                type="text"
                placeholder="Contoh: 21101123"
                class="dark:bg-dark-900 h-12 w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-sm text-gray-800 outline-none transition-all focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900/50 dark:text-white/90 dark:focus:border-brand-800"
                :class="{ 'border-error-500 focus:border-error-500 focus:ring-error-500/10': form.errors.nim }"
            />
            <p v-if="form.errors.nim" class="mt-1 text-xs font-medium text-error-500">
                {{ form.errors.nim }}
            </p>
        </div>

        <!-- Email -->
        <div class="flex flex-col gap-2">
            <label class="text-sm font-bold text-gray-700 dark:text-gray-400">
                Email <span class="text-error-500">*</span>
            </label>
            <input
                v-model="form.email"
                type="email"
                placeholder="email@example.com"
                class="dark:bg-dark-900 h-12 w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-sm text-gray-800 outline-none transition-all focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900/50 dark:text-white/90 dark:focus:border-brand-800"
                :class="{ 'border-error-500 focus:border-error-500 focus:ring-error-500/10': form.errors.email }"
            />
            <p v-if="form.errors.email" class="mt-1 text-xs font-medium text-error-500">
                {{ form.errors.email }}
            </p>
        </div>

        <!-- Nomor Telepon -->
        <div class="flex flex-col gap-2">
            <label class="text-sm font-bold text-gray-700 dark:text-gray-400">
                Nomor Telepon
                <span class="text-gray-400 font-normal text-xs ml-1">(Opsional)</span>
            </label>
            <input
                v-model="form.nomor_telepon"
                type="text"
                placeholder="Contoh: 08123456789"
                class="dark:bg-dark-900 h-12 w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-sm text-gray-800 outline-none transition-all focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900/50 dark:text-white/90 dark:focus:border-brand-800"
                :class="{ 'border-error-500 focus:border-error-500 focus:ring-error-500/10': form.errors.nomor_telepon }"
            />
            <p v-if="form.errors.nomor_telepon" class="mt-1 text-xs font-medium text-error-500">
                {{ form.errors.nomor_telepon }}
            </p>
        </div>
    </div>
</template>

<script setup lang="ts">
defineProps<{
    form: any
}>()
</script>
