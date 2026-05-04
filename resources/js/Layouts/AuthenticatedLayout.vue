<template>
    <ThemeProvider>
        <SidebarProvider>
            <AuthenticatedLayoutContent :title="title">
                <slot />
            </AuthenticatedLayoutContent>
        </SidebarProvider>
    </ThemeProvider>
</template>

<script setup lang="ts">
import ThemeProvider from '@/Layouts/Partials/ThemeProvider.vue'
import SidebarProvider from '@/Layouts/Partials/SidebarProvider.vue'
import AuthenticatedLayoutContent from './AuthenticatedLayoutContent.vue'

const props = defineProps({
    title: {
        type: String,
        default: 'Dashboard',
    },
})
</script>
