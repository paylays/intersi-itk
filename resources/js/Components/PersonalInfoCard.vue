<template>
    <div
        class="p-5 mb-6 border border-gray-200 rounded-2xl dark:border-gray-800 lg:p-6"
    >
        <div
            class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between"
        >
            <div>
                <h4
                    class="text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-6"
                >
                    Informasi Akun
                </h4>

                <div
                    class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-7 2xl:gap-x-32"
                >
                    <div>
                        <p
                            class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400"
                        >
                            Nama Lengkap
                        </p>
                        <p
                            class="text-sm font-medium text-gray-800 dark:text-white/90"
                        >
                            {{ user.name }}
                        </p>
                    </div>

                    <div>
                        <p
                            class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400"
                        >
                            Hak Akses
                        </p>
                        <p
                            class="text-sm font-medium text-gray-800 dark:text-white/90"
                        >
                            {{
                                Array.isArray(userRole)
                                    ? userRole.join(', ')
                                    : userRole
                            }}
                        </p>
                    </div>

                    <div>
                        <p
                            class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400"
                        >
                            Email
                        </p>
                        <p
                            class="text-sm font-medium text-gray-800 dark:text-white/90"
                        >
                            {{ user.email }}
                        </p>
                    </div>
                    <div v-if="user?.mahasiswa">
                        <p
                            class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400"
                        >
                            NIM
                        </p>
                        <p
                            class="text-sm font-medium text-gray-800 dark:text-white/90"
                        >
                            {{ user?.mahasiswa?.nim }}
                        </p>
                    </div>
                    <div v-if="user?.mahasiswa">
                        <p
                            class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400"
                        >
                            Nomor Telepon
                        </p>
                        <p
                            class="text-sm font-medium text-gray-800 dark:text-white/90"
                        >
                            {{ user?.mahasiswa?.nomor_telepon ?? '-' }}
                        </p>
                    </div>
                    <div v-if="user?.dosen || isDosenOrKoorpro">
                        <p
                            class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400"
                        >
                            NIP
                        </p>
                        <p
                            class="text-sm font-medium text-gray-800 dark:text-white/90"
                        >
                            {{ user?.dosen?.nip ?? '-' }}
                        </p>
                    </div>
                    <div v-if="user?.dosen || isDosenOrKoorpro">
                        <p
                            class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400"
                        >
                            Program Studi / Instansi
                        </p>
                        <p
                            class="text-sm font-medium text-gray-800 dark:text-white/90"
                        >
                            {{
                                user?.dosen?.prodi ||
                                user?.dosen?.asal_instansi ||
                                '-'
                            }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'

const props = defineProps({
    user: { type: Object, required: true },
    userRole: { type: [String, Array], required: true },
})

const isDosenOrKoorpro = computed(() => {
    const roles = (
        Array.isArray(props.userRole) ? props.userRole : [props.userRole]
    ) as string[]
    return roles.some((r: string) =>
        ['dosen', 'koorpro'].includes(r.toLowerCase()),
    )
})
</script>
