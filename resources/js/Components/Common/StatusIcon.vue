<script setup lang="ts">
import {
    getStatusIcon,
    getVerificationVariant,
    getStatusKpVariant,
    getSuratVariant,
} from '@/Composables/useStatusHelpers'
import { computed } from 'vue'

const props = defineProps<{
    status: string | null | undefined
    scale?: string | number
    type?: 'verification' | 'kp' | 'surat'
}>()

const iconName = computed(() => getStatusIcon(props.status ?? undefined))

const variant = computed(() => {
    const s = props.status ?? ''
    if (props.type === 'kp') return getStatusKpVariant(s)
    if (props.type === 'surat') return getSuratVariant(s)
    return getVerificationVariant(s)
})

const colorClass = computed(() => {
    switch (variant.value) {
        case 'success':
            return 'text-success-500'
        case 'warning':
            return 'text-warning-500'
        case 'error':
            return 'text-error-500'
        default:
            return 'text-gray-400'
    }
})
</script>

<template>
    <v-icon
        v-if="status"
        :name="iconName"
        :scale="scale || '1'"
        :class="colorClass"
    />
</template>
