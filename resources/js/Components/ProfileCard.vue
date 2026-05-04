<template>
    <div
        class="p-5 mb-6 border border-gray-200 rounded-2xl dark:border-gray-800 lg:p-6"
    >
        <div
            class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between"
        >
            <div class="flex flex-col items-center w-full gap-6 xl:flex-row">
                <!-- Profile Image -->
                <div class="relative">
                    <div
                        class="w-20 h-20 overflow-hidden border border-gray-200 rounded-full dark:border-gray-800"
                    >
                        <img
                            :src="photoPreview || userPhotoUrl"
                            alt="user"
                            class="object-cover w-full h-full"
                            style="background: transparent"
                        />
                    </div>

                    <!-- Edit Button for Photo -->
                    <label
                        v-if="!hideActions"
                        class="absolute bottom-0 right-0 flex items-center justify-center bg-white border border-gray-200 rounded-full shadow-sm cursor-pointer size-7 dark:bg-gray-900 dark:border-gray-800"
                    >
                        <svg
                            class="text-gray-500 fill-current"
                            width="14"
                            height="14"
                            viewBox="0 0 18 18"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                fill-rule="evenodd"
                                clip-rule="evenodd"
                                d="M15.0911 2.78206C14.2125 1.90338 12.7878 1.90338 11.9092 2.78206L4.57524 10.116C4.26682 10.4244 4.0547 10.8158 3.96468 11.2426L3.31231 14.3352C3.25997 14.5833 3.33653 14.841 3.51583 15.0203C3.69512 15.1996 3.95286 15.2761 4.20096 15.2238L7.29355 14.5714C7.72031 14.4814 8.11172 14.2693 8.42013 13.9609L15.7541 6.62695C16.6327 5.74827 16.6327 4.32365 15.7541 3.44497L15.0911 2.78206ZM12.9698 3.84272C13.2627 3.54982 13.7376 3.54982 14.0305 3.84272L14.6934 4.50563C14.9863 4.79852 14.9863 5.2734 14.6934 5.56629L14.044 6.21573L12.3204 4.49215L12.9698 3.84272ZM11.2597 5.55281L5.6359 11.1766C5.53309 11.2794 5.46238 11.4099 5.43238 11.5522L5.01758 13.5185L6.98394 13.1037C7.1262 13.0737 7.25666 13.003 7.35947 12.9002L12.9833 7.27639L11.2597 5.55281Z"
                                fill="currentColor"
                            />
                        </svg>
                        <input
                            type="file"
                            class="hidden"
                            accept="image/*"
                            @change="$emit('photoSelect', $event)"
                        />
                    </label>
                </div>

                <div class="order-3 xl:order-2">
                    <h4
                        class="mb-2 text-lg font-semibold text-center text-gray-800 dark:text-white/90 xl:text-left"
                    >
                        {{ user.name }}
                    </h4>
                    <div
                        class="flex flex-col items-center gap-1 text-center xl:flex-row xl:gap-3 xl:text-left"
                    >
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ user.email }}
                        </p>
                        <div
                            class="hidden h-3.5 w-px bg-gray-300 dark:bg-gray-700 xl:block"
                        ></div>

                        <!-- Badge Section (Multiple Roles Support) -->
                        <div
                            class="flex flex-wrap items-center justify-center gap-2 xl:justify-start"
                        >
                            <Badge
                                v-for="role in displayRoles"
                                :key="role"
                                :color="getBadgeColor(role)"
                                :startIcon="UserCircleIcon"
                            >
                                {{ role }}
                            </Badge>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Photo Actions (Save/Cancel/Delete) -->
            <div
                v-if="!hideActions && (photoPreview || hasCustomPhoto)"
                class="flex flex-wrap items-center justify-center gap-2 xl:justify-end"
            >
                <template v-if="photoPreview">
                    <button
                        @click="$emit('cancelPhotoUpdate')"
                        class="px-4 py-2 text-sm font-medium text-error-600 bg-error-50 rounded-lg hover:bg-error-100 transition-colors dark:bg-error-500/10 dark:text-error-500"
                    >
                        Batal
                    </button>
                    <button
                        @click="$emit('updatePhoto')"
                        class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 transition-colors shadow-sm"
                    >
                        Simpan Foto
                    </button>
                </template>
                <button
                    v-else-if="hasCustomPhoto"
                    @click="$emit('deletePhoto')"
                    class="px-4 py-2 text-sm font-medium text-error-600 border border-error-200 rounded-lg hover:bg-error-50 transition-colors dark:border-error-800 dark:hover:bg-error-500/10"
                >
                    Hapus Foto
                </button>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import Badge from '@/Components/Common/Badge.vue'
import { UserCircleIcon } from 'lucide-vue-next'
import { computed } from 'vue'

interface Props {
    user: any
    userRole: string | string[]
    userPhotoUrl: string
    photoPreview?: string | null
    hasCustomPhoto?: boolean
    hideActions?: boolean
}

const props = withDefaults(defineProps<Props>(), {
    photoPreview: null,
    hasCustomPhoto: false,
    hideActions: false,
})

defineEmits(['photoSelect', 'cancelPhotoUpdate', 'updatePhoto', 'deletePhoto'])

const displayRoles = computed<string[]>(() => {
    const roles = props.userRole
    if (Array.isArray(roles)) return roles as string[]
    return [roles as string]
})

const getBadgeColor = (role: string) => {
    const r = role.toLowerCase()
    const map: Record<string, 'primary' | 'success' | 'error' | 'info'> = {
        mahasiswa: 'primary',
        dosen: 'success',
        koorpro: 'error',
        tendik: 'info',
    }
    return map[r] || 'primary'
}
</script>
