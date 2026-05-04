<template>
    <Head title="Edit Profile" />

    <AuthenticatedLayout>
        <PageBreadcrumb pageTitle="User Profile" />

        <div
            class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] lg:p-6"
        >
            <h3
                class="mb-5 text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-7"
            >
                Profile
            </h3>

            <!-- Profile Header / Photo Section -->
            <ProfileCard
                :user="user"
                :user-role="userRole"
                :user-photo-url="userPhotoUrl"
                :photo-preview="photoPreview ?? undefined"
                :has-custom-photo="hasCustomPhoto"
                @photo-select="handlePhotoSelect"
                @cancel-photo-update="cancelPhotoUpdate"
                @update-photo="updatePhoto"
                @delete-photo="deletePhoto"
            />

            <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
                <div class="xl:col-span-1 space-y-6">
                    <!-- Personal Info -->
                    <PersonalInfoCard :user="user" :user-role="userRole" />

                    <!-- Signature Section -->
                    <SignatureCard
                        :user-signature-url="userSignatureUrl ?? undefined"
                        @signature-upload="handleSignatureUpload"
                    />
                </div>

                <div class="xl:col-span-1 space-y-6">
                    <!-- Security / Password Section -->
                    <SecurityCard
                        :form="passwordForm"
                        @submit-password="updatePassword"
                    />
                </div>
            </div>
        </div>

        <!-- Delete Photo Confirmation Modal -->
        <Modal
            v-if="isDeleteModalOpen"
            :fullScreenBackdrop="true"
            @close="isDeleteModalOpen = false"
        >
            <template #body>
                <div
                    class="relative w-full max-w-[570px] rounded-3xl bg-white p-6 dark:bg-gray-900 lg:p-10"
                >
                    <div class="text-center">
                        <div class="flex justify-center mb-6">
                            <div
                                class="flex items-center justify-center bg-error-50 dark:bg-error-500/15 text-error-600 rounded-full size-20"
                            >
                                <svg
                                    width="40"
                                    height="40"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        d="M19 7L18.1327 19.1425C18.0579 20.1891 17.187 21 16.1378 21H7.86224C6.81296 21 5.94208 20.1891 5.86732 19.1425L5 7M10 11V17M14 11V17M15 7V4C15 3.44772 14.5523 3 14 3H10C9.44772 3 9 3.44772 9 4V7M4 7H20"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </svg>
                            </div>
                        </div>
                        <h4
                            class="mb-2 text-2xl font-semibold text-gray-800 dark:text-white/90 sm:text-title-sm"
                        >
                            Hapus Foto Profil?
                        </h4>
                        <p
                            class="text-sm leading-6 text-gray-500 dark:text-gray-400"
                        >
                            Apakah Anda yakin ingin menghapus foto profil ini?
                            Tindakan ini tidak dapat dibatalkan.
                        </p>

                        <div
                            class="flex items-center justify-center w-full gap-3 mt-8"
                        >
                            <Button
                                size="sm"
                                variant="outline"
                                @click="isDeleteModalOpen = false"
                            >
                                Batal
                            </Button>
                            <Button
                                size="sm"
                                class="bg-error-600 hover:bg-error-700"
                                @click="confirmDeletePhoto"
                            >
                                Ya, Hapus
                            </Button>
                        </div>
                    </div>
                </div>
            </template>
        </Modal>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { Head, useForm, usePage, router } from '@inertiajs/vue3'
import { ref, computed } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageBreadcrumb from '@/Components/Common/PageBreadcrumb.vue'
import ProfileCard from '@/Components/ProfileCard.vue'
import PersonalInfoCard from '@/Components/PersonalInfoCard.vue'
import SignatureCard from '@/Components/SignatureCard.vue'
import SecurityCard from '@/Components/SecurityCard.vue'
import Modal from '@/Components/Common/Modal.vue'
import Button from '@/Components/Common/Button.vue'
import defaultUserImage from '@/assets/images/default-user.png'

const props = defineProps({
    user: { type: Object, required: true },
})

const page = usePage()
const isDeleteModalOpen = ref(false)

const userRole = computed(() => {
    const roles = page.props.auth?.roles
    return Array.isArray(roles) && roles.length > 0 ? roles : ['User']
})

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
})

const updatePassword = () => {
    passwordForm.put(route('profile.password.update'), {
        preserveScroll: true,
        onSuccess: () => passwordForm.reset(),
    })
}

const photoPreview = ref<string | null>(null)
const assetsForm = useForm({
    photo: null as File | null,
    signature: null as File | null,
})

const userPhotoUrl = computed(() => {
    if (props.user.photo) {
        return props.user.photo.startsWith('http')
            ? props.user.photo
            : `/storage/${props.user.photo}`
    }
    return defaultUserImage
})

const userSignatureUrl = computed(() =>
    props.user.signature ? `/storage/${props.user.signature}` : null,
)

const hasCustomPhoto = computed(() => !!props.user.photo)

const handlePhotoSelect = (event: any) => {
    const file = event.target.files[0]
    if (file) {
        photoPreview.value = URL.createObjectURL(file)
        assetsForm.photo = file
    }
}

const cancelPhotoUpdate = () => {
    photoPreview.value = null
    assetsForm.photo = null
}

const updatePhoto = () => {
    assetsForm.post(route('profile.assets.update'), {
        preserveScroll: true,
        onSuccess: () => {
            photoPreview.value = null
            assetsForm.photo = null
        },
    })
}

const deletePhoto = () => {
    isDeleteModalOpen.value = true
}

const confirmDeletePhoto = () => {
    router.delete(route('profile.assets.delete'), {
        preserveScroll: true,
        onSuccess: () => {
            photoPreview.value = null
            assetsForm.photo = null
            isDeleteModalOpen.value = false
        },
    })
}

const handleSignatureUpload = (event: any) => {
    const file = event.target.files[0]
    if (file) {
        const formData = new FormData()
        formData.append('signature', file)

        router.post(route('profile.assets.update'), formData, {
            preserveScroll: true,
            forceFormData: true,
        })
    }
}
</script>
