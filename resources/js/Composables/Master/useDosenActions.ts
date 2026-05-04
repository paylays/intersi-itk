import { ref } from 'vue'
import { useForm, router } from '@inertiajs/vue3'
import { Dosen } from '@/types'

export function useDosenActions() {
    const isEditing = ref(false)
    const modalTitle = ref('')
    const isFormModalOpen = ref(false)
    const isDeleteModalOpen = ref(false)
    const deleteId = ref<number | null>(null)

    const form = useForm({
        id: null as number | null,
        name: '',
        email: '',
        nip: '',
        prodi: '',
        asal_instansi: '',
        jabatan_akademik: '',
        roles: [] as Array<{ value: string; label: string }>,
    })

    const openCreateModal = () => {
        isEditing.value = false
        modalTitle.value = 'Tambah Dosen'
        form.clearErrors()
        form.reset()
        form.roles = []
        isFormModalOpen.value = true
    }

    const openEditModal = (dosen: Dosen) => {
        isEditing.value = true
        modalTitle.value = 'Edit Dosen'
        form.clearErrors()

        form.id = dosen.id
        form.name = dosen.nama_dosen
        form.email = dosen.email
        form.nip = dosen.nip
        form.jabatan_akademik = dosen.jabatan_akademik
        form.prodi = dosen.prodi
        form.asal_instansi = dosen.asal_instansi

        if (dosen.user && dosen.user.roles) {
            form.roles = dosen.user.roles
                .filter((r: any) => r.name !== 'dosen')
                .map((r: any) => ({
                    value: r.name,
                    label:
                        r.name === 'koorpro'
                            ? 'Koordinator Prodi'
                            : r.name === 'tendik'
                              ? 'Tendik'
                              : r.name,
                }))
        } else {
            form.roles = []
        }

        isFormModalOpen.value = true
    }

    const save = () => {
        // Serialize roles to string array before sending
        const rolesPayload = form.roles.map((r: any) => r.value)

        if (isEditing.value && form.id) {
            form.transform(data => ({ ...data, roles: rolesPayload })).put(
                route('master.dosen.update', form.id),
                {
                    onSuccess: () => {
                        isFormModalOpen.value = false
                    },
                },
            )
        } else {
            form.transform(data => ({ ...data, roles: rolesPayload })).post(
                route('master.dosen.store'),
                {
                    onSuccess: () => {
                        isFormModalOpen.value = false
                        form.reset()
                        form.roles = []
                    },
                },
            )
        }
    }

    const confirmDelete = (id: number) => {
        deleteId.value = id
        isDeleteModalOpen.value = true
    }

    const destroy = () => {
        if (deleteId.value === null) return

        router.delete(route('master.dosen.destroy', deleteId.value), {
            onSuccess: () => {
                isDeleteModalOpen.value = false
                deleteId.value = null
            },
        })
    }

    return {
        form,
        isEditing,
        modalTitle,
        deleteId,
        isFormModalOpen,
        isDeleteModalOpen,
        openCreateModal,
        openEditModal,
        save,
        confirmDelete,
        destroy,
    }
}
