<template>
    <div class="min-h-screen xl:flex bg-gray-50 dark:bg-gray-900">
        <AppSidebar />
        <Backdrop />
        <div
            class="min-w-0 flex-1 transition-all duration-300 ease-in-out"
            :class="[
                isExpanded || isHovered ? 'lg:ml-[290px]' : 'lg:ml-[90px]',
            ]"
        >
            <AppHeader :title="title" />
            <main class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
                <!-- Flash Messages -->
                <div class="fixed top-20 right-4 z-50 flex flex-col gap-3">
                    <Notification
                        v-if="$page.props.flash?.success"
                        :key="$page.props.flash.success"
                        type="success"
                        :message="$page.props.flash.success"
                    />
                    <Notification
                        v-if="$page.props.flash?.error"
                        :key="$page.props.flash.error"
                        type="error"
                        :message="$page.props.flash.error"
                    />
                </div>

                <slot />
            </main>
        </div>
    </div>
</template>

<script setup lang="ts">
import AppSidebar from '@/Layouts/Partials/AppSidebar.vue'
import AppHeader from '@/Layouts/Partials/AppHeader.vue'
import Backdrop from '@/Layouts/Partials/Backdrop.vue'
import Notification from '@/Components/Common/Notification.vue'
import { useSidebar } from '@/Composables/useSidebar'

const props = defineProps({
    title: {
        type: String,
        default: 'Dashboard',
    },
})

const { isExpanded, isHovered } = useSidebar()
</script>
