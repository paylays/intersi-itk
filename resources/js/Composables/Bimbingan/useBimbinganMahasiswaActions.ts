import { ref } from 'vue'
import { useForm } from '@inertiajs/vue3'
import type { Bimbingan } from '@/types'

export function useBimbinganMahasiswaActions() {
    const isFormModalOpen = ref(false)
    const isDeleteModalOpen = ref(false)
    const isEdit = ref(false)
    const modalTitle = ref('')
    const selectedId = ref<number | null>(null)

    const form = useForm({
        tanggal_bimbingan: '',
        rangkuman: '',
        keterangan: '',
    })

    const openCreateModal = () => {
        isEdit.value = false
        modalTitle.value = 'Tambah Catatan Bimbingan'
        selectedId.value = null
        form.clearErrors()
        form.reset()

        isFormModalOpen.value = true
    }

    const openEditModal = (item: Bimbingan) => {
        isEdit.value = true
        modalTitle.value = 'Edit Catatan Bimbingan'
        selectedId.value = item.id
        form.clearErrors()

        // Assign Data
        form.tanggal_bimbingan = item.tanggal_bimbingan
        form.rangkuman = item.rangkuman
        form.keterangan = item.keterangan || ''

        isFormModalOpen.value = true
    }

    const save = () => {
        if (isEdit.value && selectedId.value) {
            form.put(route('bimbingan.mahasiswa.update', selectedId.value), {
                onSuccess: () => {
                    isFormModalOpen.value = false
                    form.reset()
                },
            })
        } else {
            form.post(route('bimbingan.mahasiswa.store'), {
                onSuccess: () => {
                    isFormModalOpen.value = false
                    form.reset()
                },
            })
        }
    }

    const confirmDelete = (id: number) => {
        selectedId.value = id
        isDeleteModalOpen.value = true
    }

    const destroy = () => {
        if (selectedId.value === null) return

        form.delete(route('bimbingan.mahasiswa.destroy', selectedId.value), {
            onSuccess: () => {
                isDeleteModalOpen.value = false
                selectedId.value = null
            },
        })
    }

    return {
        form,
        isEdit,
        modalTitle,
        isFormModalOpen,
        isDeleteModalOpen,
        openCreateModal,
        openEditModal,
        save,
        confirmDelete,
        destroy,
    }
}
