<template>
    <aside
        :class="[
            'fixed mt-16 flex flex-col lg:mt-0 top-0 px-5 left-0 bg-white dark:bg-gray-900 dark:border-gray-800 text-gray-900 h-screen transition-all duration-300 ease-in-out z-99999 border-r border-gray-200',
            {
                'lg:w-[290px]': isExpanded || isMobileOpen || isHovered,
                'lg:w-[90px]': !isExpanded && !isHovered,
                'translate-x-0 w-[290px]': isMobileOpen,
                '-translate-x-full': !isMobileOpen,
                'lg:translate-x-0': true,
            },
        ]"
        @mouseenter="!isExpanded && (isHovered = true)"
        @mouseleave="isHovered = false"
    >
        <div
            :class="[
                'py-8 flex',
                !isExpanded && !isHovered
                    ? 'lg:justify-center'
                    : 'justify-center',
            ]"
        >
            <Link href="/dashboard">
                <div class="flex items-center gap-2">
                    <div
                        v-if="isExpanded || isHovered || isMobileOpen"
                        class="relative w-[250px] overflow-hidden"
                    >
                        <div class="logo-slider-track flex items-center">
                            <!-- Original Logo Set -->
                            <div class="flex items-center space-x-4 pr-4">
                                <img
                                    src="/images/logo-itk.svg"
                                    alt="ITK"
                                    class="h-7 w-auto transition-all hover:scale-110"
                                />
                                <img
                                    src="/images/logo-fsti.svg"
                                    alt="FSTI"
                                    class="h-7 w-auto transition-all hover:scale-110"
                                />
                                <img
                                    src="/images/logo-si.svg"
                                    alt="SI"
                                    class="h-7 w-auto transition-all hover:scale-110"
                                />
                                <img
                                    src="/images/logo-intersi-full.svg"
                                    alt="Intersi"
                                    class="h-7 w-auto transition-all hover:scale-110"
                                />
                            </div>
                            <!-- Duplicated Logo Set for Infinite Effect -->
                            <div class="flex items-center space-x-8 pr-8">
                                <img
                                    src="/images/logo-itk.svg"
                                    alt="ITK"
                                    class="h-7 w-auto transition-all hover:scale-110"
                                />
                                <img
                                    src="/images/logo-fsti.svg"
                                    alt="FSTI"
                                    class="h-7 w-auto transition-all hover:scale-110"
                                />
                                <img
                                    src="/images/logo-si.svg"
                                    alt="SI"
                                    class="h-7 w-auto transition-all hover:scale-110"
                                />
                                <img
                                    src="/images/logo-intersi-full.svg"
                                    alt="Intersi"
                                    class="h-7 w-auto transition-all hover:scale-110"
                                />
                            </div>
                        </div>
                    </div>
                    <img
                        v-else
                        src="/images/logo-intersi-small.svg"
                        alt="Logo"
                        width="32"
                        height="32"
                        class="hover:scale-110 transition-transform"
                    />
                </div>
            </Link>
        </div>
        <div
            class="flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar"
        >
            <nav class="mb-6">
                <div class="flex flex-col gap-4">
                    <div>
                        <ul class="flex flex-col gap-4">
                            <li v-for="(item, index) in menuList" :key="index">
                                <!-- Menu Title (Group Heading) -->
                                <h2
                                    v-if="item.className === 'menu-title'"
                                    :class="[
                                        'mb-4 text-xs uppercase flex leading-[20px] text-gray-400 mt-4',
                                        !isExpanded && !isHovered
                                            ? 'lg:justify-center'
                                            : 'justify-start',
                                    ]"
                                >
                                    <template
                                        v-if="
                                            isExpanded ||
                                            isHovered ||
                                            isMobileOpen
                                        "
                                    >
                                        {{ item.title }}
                                    </template>
                                    <MoreDots v-else />
                                </h2>

                                <!-- Normal Menu Item -->
                                <template v-else>
                                    <button
                                        v-if="item.subMenuItems"
                                        @click="toggleSubmenu(0, index)"
                                        :class="[
                                            'menu-item group w-full',
                                            {
                                                'menu-item-active':
                                                    isSubmenuOpen(0, index),
                                                'menu-item-inactive':
                                                    !isSubmenuOpen(0, index),
                                            },
                                            !isExpanded && !isHovered
                                                ? 'lg:justify-center'
                                                : 'lg:justify-start',
                                        ]"
                                    >
                                        <span
                                            :class="[
                                                isSubmenuOpen(0, index)
                                                    ? 'menu-item-icon-active'
                                                    : 'menu-item-icon-inactive',
                                            ]"
                                        >
                                            <component
                                                :is="
                                                    getIcon(
                                                        item.icons ||
                                                            'flaticon-grid',
                                                    )
                                                "
                                            />
                                        </span>
                                        <span
                                            v-if="
                                                isExpanded ||
                                                isHovered ||
                                                isMobileOpen
                                            "
                                            class="menu-item-text"
                                            >{{ item.title }}</span
                                        >
                                        <ChevronDownIcon
                                            v-if="
                                                isExpanded ||
                                                isHovered ||
                                                isMobileOpen
                                            "
                                            :class="[
                                                'ml-auto w-5 h-5 transition-transform duration-200',
                                                {
                                                    'rotate-180 text-brand-500':
                                                        isSubmenuOpen(0, index),
                                                },
                                            ]"
                                        />
                                    </button>
                                    <Link
                                        v-else-if="item.to"
                                        :href="item.to"
                                        :class="[
                                            'menu-item group',
                                            {
                                                'menu-item-active': isActive(
                                                    item.to,
                                                ),
                                                'menu-item-inactive': !isActive(
                                                    item.to,
                                                ),
                                            },
                                            !isExpanded && !isHovered
                                                ? 'lg:justify-center'
                                                : 'lg:justify-start',
                                        ]"
                                    >
                                        <span
                                            :class="[
                                                isActive(item.to)
                                                    ? 'menu-item-icon-active'
                                                    : 'menu-item-icon-inactive',
                                            ]"
                                        >
                                            <component
                                                :is="
                                                    getIcon(
                                                        item.icons ||
                                                            'flaticon-grid',
                                                    )
                                                "
                                            />
                                        </span>
                                        <span
                                            v-if="
                                                isExpanded ||
                                                isHovered ||
                                                isMobileOpen
                                            "
                                            class="menu-item-text"
                                            >{{ item.title }}</span
                                        >
                                    </Link>
                                    <transition
                                        @enter="startTransition"
                                        @after-enter="endTransition"
                                        @before-leave="startTransition"
                                        @after-leave="endTransition"
                                    >
                                        <div
                                            v-show="
                                                isSubmenuOpen(0, index) &&
                                                (isExpanded ||
                                                    isHovered ||
                                                    isMobileOpen)
                                            "
                                        >
                                            <ul class="mt-2 space-y-1 ml-9">
                                                <li
                                                    v-for="subItem in item.subMenuItems"
                                                    :key="subItem.menu"
                                                >
                                                    <Link
                                                        v-if="subItem.to"
                                                        :href="subItem.to"
                                                        :class="[
                                                            'menu-dropdown-item',
                                                            {
                                                                'menu-dropdown-item-active':
                                                                    isActive(
                                                                        subItem.to,
                                                                    ),
                                                                'menu-dropdown-item-inactive':
                                                                    !isActive(
                                                                        subItem.to,
                                                                    ),
                                                            },
                                                        ]"
                                                    >
                                                        {{ subItem.menu }}
                                                    </Link>
                                                </li>
                                            </ul>
                                        </div>
                                    </transition>
                                </template>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
    </aside>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { usePage, Link } from '@inertiajs/vue3'
import { getMenuList } from '@/Layouts/Menu'

import {
    GridIcon,
    CalenderIcon,
    UserCircleIcon,
    TaskIcon,
    MailIcon,
    DocsIcon,
    ChevronDownIcon,
    PageIcon,
    ListIcon,
    MoreDots,
} from '@/Components/Icons'
import BoxCubeIcon from '@/Components/Icons/BoxCubeIcon.vue'
import { useSidebar } from '@/Composables/useSidebar'

const page = usePage()
const roles = computed(
    () => (page.props.auth as any)?.user?.roles?.map((r: any) => r.name) || [],
)
const menuList = computed(() => getMenuList(roles.value))

const { isExpanded, isMobileOpen, isHovered, openSubmenu } = useSidebar()

const isActive = (path: string) => page.url === path

const toggleSubmenu = (groupIndex: number, itemIndex: number) => {
    const key = `${groupIndex}-${itemIndex}`
    openSubmenu.value = openSubmenu.value === key ? null : key
}

const isSubmenuOpen = (groupIndex: number, itemIndex: number) => {
    const key = `${groupIndex}-${itemIndex}`
    const item = menuList.value[itemIndex]
    return (
        openSubmenu.value === key ||
        item?.subMenuItems?.some(
            (subItem: any) => subItem.to && isActive(subItem.to),
        )
    )
}

const getIcon = (iconName: string) => {
    const iconMap: any = {
        'flaticon-home': GridIcon,
        'flaticon-document': DocsIcon,
        'flaticon-incoming-message': MailIcon,
        'flaticon-notes': ListIcon,
        'flaticon-user-1': UserCircleIcon,
        'flaticon-calendar': CalenderIcon,
        'flaticon-registration': TaskIcon,
        'flaticon-exam': PageIcon,
        'flaticon-grid': BoxCubeIcon,
    }
    return iconMap[iconName] || BoxCubeIcon
}

const startTransition = (el: any) => {
    el.style.height = 'auto'
    const height = el.scrollHeight
    el.style.height = '0px'
    el.offsetHeight // force reflow
    el.style.height = height + 'px'
}

const endTransition = (el: any) => {
    el.style.height = ''
}
</script>

<style scoped>
.logo-slider-track {
    animation: marquee 20s linear infinite;
    width: max-content;
}

.logo-slider-track:hover {
    animation-play-state: paused;
}

@keyframes marquee {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%);
    }
}
</style>
