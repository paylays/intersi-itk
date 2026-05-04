<template>
    <div class="relative inline-block" ref="dropdownRef">
        <button
            type="button"
            @click.prevent="toggleDropdown"
            class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 hover:bg-gray-50 dark:hover:bg-white/5 transition-all outline-none focus:ring-2 focus:ring-brand-500/10 focus:border-brand-500"
        >
            <slot name="label">
                {{ label }}
            </slot>
            <svg
                class="duration-200 ease-in-out stroke-current"
                :class="{ 'rotate-180': isOpen }"
                width="20"
                height="20"
                viewBox="0 0 20 20"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >
                <path
                    d="M4.79199 7.396L10.0003 12.6043L15.2087 7.396"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />
            </svg>
        </button>
        <transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="transform scale-95 opacity-0"
            enter-to-class="transform scale-100 opacity-100"
            leave-active-class="transition duration-75 ease-in"
            leave-from-class="transform scale-100 opacity-100"
            leave-to-class="transform scale-95 opacity-0"
        >
            <div
                v-if="isOpen"
                class="absolute left-0 top-full z-40 mt-2 w-full min-w-[200px] rounded-2xl border border-gray-200 bg-white p-3 shadow-theme-lg dark:border-gray-800 dark:bg-[#1E2635]"
            >
                <ul class="flex flex-col gap-1">
                    <li v-for="item in items" :key="item.value || item.text">
                        <button
                            type="button"
                            @click="handleItemClick(item)"
                            class="w-full text-left flex items-center rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/5 transition-colors"
                        >
                            <slot name="item" :item="item">
                                {{ item.label || item.text }}
                            </slot>
                        </button>
                    </li>
                </ul>
            </div>
        </transition>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

const props = defineProps({
    label: { type: String, default: 'Select Option' },
    items: {
        type: Array,
        default: () => [
            { label: 'Edit Profile', value: 'edit' },
            { label: 'Account Settings', value: 'settings' },
            { label: 'License', value: 'license' },
            { label: 'Support', value: 'support' },
        ],
    },
})

const emit = defineEmits(['select'])

const isOpen = ref(false)
const dropdownRef = ref(null)

const toggleDropdown = () => {
    isOpen.value = !isOpen.value
}

const closeDropdown = () => {
    isOpen.value = false
}

const handleItemClick = item => {
    emit('select', item)
    closeDropdown()
}

const handleClickOutside = event => {
    if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
        closeDropdown()
    }
}

onMounted(() => {
    document.addEventListener('mousedown', handleClickOutside)
})

onUnmounted(() => {
    document.removeEventListener('mousedown', handleClickOutside)
})
</script>
