<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <div class="space-y-6 pb-2">
            <WelcomeCard
                label="Dashboard Mahasiswa"
                :user-name="user.name"
                description="Pantau progres KP, bimbingan dan jadwal penting Anda dari satu tempat yang ringkas."
                :highlights="welcomeHighlights"
                :active-periode="activePeriode"
                gradient-class="bg-linear-to-br from-sky-50 via-white to-blue-50"
                dark-gradient-class="dark:from-sky-500/10 dark:via-gray-900 dark:to-blue-500/10"
                label-color-class="text-sky-700 dark:text-sky-300"
            />

            <DocumentStatusCard :document-statuses="documentStatuses" />
        </div>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { Head } from '@inertiajs/vue3'
import WelcomeCard from '@/Components/Dashboard/WelcomeCard.vue'
import DocumentStatusCard from '@/Components/Dashboard/DocumentStatusCard.vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

type Tone = 'neutral' | 'info' | 'warning' | 'success' | 'danger'

interface MahasiswaDashboardProps {
    user: {
        name: string
    }
    mahasiswaSummary: {
        nim: string
        statusKp: {
            label: string
            color: Tone
        }
    }
    activePeriode: {
        label: string
        status: string
        color: Tone
    }
    documentStatuses: Record<
        string,
        {
            title: string
            label: string
            color: Tone
            icon: string
        }
    >
}

const props = withDefaults(defineProps<MahasiswaDashboardProps>(), {
    mahasiswaSummary: () => ({
        nim: '-',
        statusKp: { label: 'Belum KP', color: 'warning' },
    }),
    activePeriode: () => ({
        label: 'Belum ada periode aktif',
        status: 'Non-Aktif',
        color: 'warning',
    }),
    documentStatuses: () => ({}),
})

const welcomeHighlights = computed(() => [
    {
        label: 'NIM',
        value: props.mahasiswaSummary.nim || '-',
        tone: 'info' as Tone,
    },
    {
        label: 'Status',
        value: props.mahasiswaSummary.statusKp.label,
        tone: props.mahasiswaSummary.statusKp.color,
    },
])
</script>
