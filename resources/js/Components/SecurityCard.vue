<template>
  <div class="p-5 mb-6 border border-gray-200 rounded-2xl dark:border-gray-800 lg:p-6">
    <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-6">
      Keamanan Akun
    </h4>
    
    <form @submit.prevent="$emit('submitPassword')">
      <div class="space-y-5">
        <!-- Current Password -->
        <div>
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Password Saat Ini
          </label>
          <div class="relative">
            <input
              :type="showCurrent ? 'text' : 'password'"
              v-model="form.current_password"
              placeholder="Masukkan password lama"
              class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
              :class="{ 'border-error-500': form.errors.current_password }"
            />
            <button
              type="button"
              @click="showCurrent = !showCurrent"
              class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400"
            >
              <EyeIcon v-if="!showCurrent" class="size-5" />
              <EyeOffIcon v-else class="size-5" />
            </button>
          </div>
          <p v-if="form.errors.current_password" class="mt-1 text-xs text-error-500">{{ form.errors.current_password }}</p>
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
          <!-- New Password -->
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
              Password Baru
            </label>
            <div class="relative">
              <input
                :type="showNew ? 'text' : 'password'"
                v-model="form.password"
                placeholder="Minimal 8 karakter"
                class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                :class="{ 'border-error-500': form.errors.password }"
              />
              <button
                type="button"
                @click="showNew = !showNew"
                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400"
              >
                <EyeIcon v-if="!showNew" class="size-5" />
                <EyeOffIcon v-else class="size-5" />
              </button>
            </div>
            <p v-if="form.errors.password" class="mt-1 text-xs text-error-500">{{ form.errors.password }}</p>
          </div>

          <!-- Confirm Password -->
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
              Konfirmasi Password
            </label>
            <div class="relative">
              <input
                :type="showConfirm ? 'text' : 'password'"
                v-model="form.password_confirmation"
                placeholder="Ulangi password baru"
                class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
              />
              <button
                type="button"
                @click="showConfirm = !showConfirm"
                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400"
              >
                <EyeIcon v-if="!showConfirm" class="size-5" />
                <EyeOffIcon v-else class="size-5" />
              </button>
            </div>
          </div>
        </div>

        <div class="flex justify-end pt-2">
          <button
            type="submit"
            class="px-5 py-2.5 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 transition-colors disabled:opacity-50 shadow-sm"
            :disabled="form.processing"
          >
            {{ form.processing ? 'Menyimpan...' : 'Update Password' }}
          </button>
        </div>
      </div>
    </form>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { EyeIcon, EyeOffIcon } from 'lucide-vue-next'

const props = defineProps({
  form: { type: Object, required: true }
})

defineEmits(['submitPassword'])

const showCurrent = ref(false)
const showNew = ref(false)
const showConfirm = ref(false)
</script>
