<template>
    <div class="relative" ref="dropdownRef">
        <button
            class="flex items-center text-gray-700 dark:text-gray-400"
            @click.prevent="toggleDropdown"
        >
            <Avatar
                :src="userPhotoUrl"
                size="medium"
                status="online"
                class="mr-1"
            />
            <div class="hidden md:flex flex-col mr-3 items-start text-left">
                <span class="block font-medium text-theme-sm">{{
                    shortUserName
                }}</span>
                <span
                    class="block text-theme-xs text-gray-500 dark:text-gray-400"
                >
                    {{ userRole }}
                </span>
            </div>
            <ChevronDownIcon :class="{ 'rotate-180': dropdownOpen }" />
        </button>

        <!-- Dropdown Start -->
        <div
            v-if="dropdownOpen"
            class="absolute right-0 mt-[17px] flex w-[260px] flex-col rounded-2xl border border-gray-200 bg-white p-3 shadow-theme-lg dark:border-gray-800 dark:bg-gray-dark"
        >
            <div
                class="px-3 py-2 border-b border-gray-100 dark:border-gray-800 mb-2 pb-3"
            >
                <span
                    class="block font-medium text-gray-700 text-theme-sm dark:text-gray-400"
                >
                    {{ user.name }}
                </span>
                <span
                    class="mt-0.5 block text-theme-xs text-gray-500 dark:text-gray-400"
                >
                    {{ user.email }}
                </span>
            </div>

            <ul
                class="flex flex-col gap-1 pb-3 border-b border-gray-200 dark:border-gray-800"
            >
                <li v-for="item in menuItems" :key="item.href">
                    <Link
                        :href="item.href"
                        class="flex items-center gap-3 px-3 py-2 font-medium text-gray-700 rounded-lg group text-theme-sm hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300"
                        @click="closeDropdown"
                    >
                        <component
                            :is="item.icon"
                            class="text-gray-500 group-hover:text-gray-700 dark:group-hover:text-gray-300"
                        />
                        {{ item.text }}
                    </Link>
                </li>
            </ul>
            <Link
                href="/logout"
                method="post"
                as="button"
                class="flex items-center w-full gap-3 px-3 py-2 mt-3 font-medium text-error-500 rounded-lg group text-theme-sm hover:bg-error-50 dark:hover:bg-error-500/10 transition-colors"
            >
                <LogoutIcon class="text-error-500" />
                Sign out
            </Link>
        </div>
        <!-- Dropdown End -->
    </div>
</template>

<script setup lang="ts">
import { ChevronDownIcon, LogoutIcon, UserCircleIcon } from '@/Components/Icons'
import { Link, usePage } from '@inertiajs/vue3'
import { ref, onMounted, onUnmounted, computed } from 'vue'
import defaultUserImage from '@/assets/images/default-user.png'
import Avatar from '@/Components/Common/Avatar.vue'

const page = usePage()
const user = computed(
    () =>
        (page.props.auth as any).user || {
            name: 'Guest',
            email: '',
            photo: null,
        },
)
const shortUserName = computed(() => {
    const names = user.value.name.split(' ')
    if (names.length > 2) {
        return names.slice(0, 2).join(' ')
    }
    return user.value.name
})
const userRole = computed(() => (page.props.auth as any).roles?.[0] || 'User')

const roleBadgeColor = computed(() => {
    const role = userRole.value.toLowerCase()
    const map: Record<string, 'primary' | 'success' | 'error' | 'info'> = {
        mahasiswa: 'primary',
        dosen: 'success',
        koorpro: 'error',
        tendik: 'info',
    }
    return map[role] || 'primary'
})

const userPhotoUrl = computed(() => {
    if (user.value.photo) {
        return user.value.photo.startsWith('http')
            ? user.value.photo
            : `/storage/${user.value.photo}`
    }
    return defaultUserImage
})

const dropdownOpen = ref(false)
const dropdownRef = ref<HTMLElement | null>(null)

const menuItems = [
    { href: '/profile', icon: UserCircleIcon, text: 'Edit profile' },
]

const toggleDropdown = () => {
    dropdownOpen.value = !dropdownOpen.value
}

const closeDropdown = () => {
    dropdownOpen.value = false
}

const handleClickOutside = (event: MouseEvent) => {
    if (
        dropdownRef.value &&
        !dropdownRef.value.contains(event.target as Node)
    ) {
        closeDropdown()
    }
}

onMounted(() => {
    document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside)
})
</script>
