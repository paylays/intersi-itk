import { ref } from 'vue'
import { useForm, router } from '@inertiajs/vue3'
import { Mahasiswa } from '@/types'

export function useMahasiswaActions() {
    const isEditing = ref(false)
    const modalTitle = ref('')
    const isFormModalOpen = ref(false)
    const isDeleteModalOpen = ref(false)
    const isImportModalOpen = ref(false)
    const deleteId = ref<number | null>(null)

    const form = useForm({
        id: null as number | null,
        nama: '',
        nim: '',
        email: '',
        nomor_telepon: '',
    })

    const importForm = useForm({
        file: null as File | null,
    })

    const openCreateModal = () => {
        isEditing.value = false
        modalTitle.value = 'Tambah Mahasiswa'
        form.clearErrors()
        form.reset()
        isFormModalOpen.value = true
    }

    const openEditModal = (mahasiswa: Mahasiswa) => {
        isEditing.value = true
        modalTitle.value = 'Edit Mahasiswa'
        form.clearErrors()

        form.id = mahasiswa.id
        form.nama = mahasiswa.nama
        form.email = mahasiswa.email
        form.nim = mahasiswa.nim
        form.nomor_telepon = mahasiswa.nomor_telepon || ''

        isFormModalOpen.value = true
    }

    const save = () => {
        if (isEditing.value && form.id) {
            form.put(route('master.mahasiswa.update', form.id), {
                onSuccess: () => {
                    isFormModalOpen.value = false
                },
            })
        } else {
            form.post(route('master.mahasiswa.store'), {
                onSuccess: () => {
                    isFormModalOpen.value = false
                    form.reset()
                },
            })
        }
    }

    const confirmDelete = (id: number) => {
        deleteId.value = id
        isDeleteModalOpen.value = true
    }

    const destroy = () => {
        if (deleteId.value === null) return

        router.delete(route('master.mahasiswa.destroy', deleteId.value), {
            onSuccess: () => {
                isDeleteModalOpen.value = false
                deleteId.value = null
            },
        })
    }

    const openImportModal = () => {
        importForm.reset()
        importForm.clearErrors()
        isImportModalOpen.value = true
    }

    const submitImport = () => {
        importForm.post(route('master.mahasiswa.import'), {
            onSuccess: () => {
                isImportModalOpen.value = false
                importForm.reset()
            },
        })
    }

    return {
        form,
        importForm,
        isEditing,
        modalTitle,
        deleteId,
        isFormModalOpen,
        isDeleteModalOpen,
        isImportModalOpen,
        openCreateModal,
        openEditModal,
        openImportModal,
        submitImport,
        save,
        confirmDelete,
        destroy,
    }
}
