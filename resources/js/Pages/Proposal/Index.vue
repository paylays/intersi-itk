<template>
    <Head title="Proposal KP" />

    <AuthenticatedLayout>
        <PageBreadcrumb pageTitle="Proposal KP" />

        <div class="space-y-6">
            <div class="flex items-center justify-start">
                <Link
                    :href="route('kp.surat.permohonan.index')"
                    class="flex items-center gap-2 text-sm font-medium text-gray-500 transition-colors hover:text-brand-500 dark:text-gray-400 dark:hover:text-brand-400"
                >
                    <v-icon name="hi-solid-arrow-left" scale="1" />
                    Kembali ke Surat Permohonan KP
                </Link>
            </div>

            <div class="grid grid-cols-1 gap-6 xl:grid-cols-5">
                <div class="xl:col-span-3 space-y-6">
                    <PengajuanVerifikasiProposalCard
                        :isProposalApproved="props.isProposalApproved"
                        :proposalStatus="
                            props.proposalStatus ?? {
                                dosen: null,
                                koorpro: null,
                            }
                        "
                        :proposalId="props.proposal?.id"
                        :proposalHistory="props.proposalHistory ?? []"
                        :canUploadProposal="props.canUploadProposal ?? true"
                        :uploadProposalBlockReason="
                            props.uploadProposalBlockReason ?? ''
                        "
                    />
                </div>
                <div class="xl:col-span-2">
                    <RiwayatProposal
                        :proposalHistory="props.proposalHistory ?? []"
                    />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageBreadcrumb from '@/Components/Common/PageBreadcrumb.vue'
import PengajuanVerifikasiProposalCard from '@/Components/Domain/Proposal/PengajuanVerifikasiProposalCard.vue'
import RiwayatProposal from '@/Components/Domain/Proposal/RiwayatProposal.vue'

interface Props {
    proposal?: any | null
    proposalHistory?: any[]
    isProposalApproved?: boolean
    proposalStatus?: { dosen: string | null; koorpro: string | null } | null

    canUploadProposal?: boolean
    uploadProposalBlockReason?: string
}

const props = defineProps<Props>()
</script>
