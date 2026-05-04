import { ref } from 'vue'
import { router, useForm } from '@inertiajs/vue3'

type PanduanKpItem = {
    id: number
    judul: string
    status: string
    file_url?: string | null
}

export function usePanduanKpActions() {
    const isFormModalOpen = ref(false)
    const isDeleteModalOpen = ref(false)
    const isEditing = ref(false)
    const modalTitle = ref('')
    const deleteId = ref<number | null>(null)

    const form = useForm({
        id: null as number | null,
        judul: '',
        status: 'draft',
        file: null as File | null,
        file_url: '' as string | null,
    })

    const openCreateModal = () => {
        isEditing.value = false
        modalTitle.value = 'Tambah Panduan KP'
        form.clearErrors()
        form.reset()
        form.status = 'draft'
        form.file_url = null

        isFormModalOpen.value = true
    }

    const openEditModal = (panduan: PanduanKpItem) => {
        isEditing.value = true
        modalTitle.value = 'Edit Panduan KP'
        form.clearErrors()

        form.id = panduan.id
        form.judul = panduan.judul
        form.status = panduan.status
        form.file = null
        form.file_url = panduan.file_url || null

        isFormModalOpen.value = true
    }

    const save = () => {
        if (isEditing.value && form.id) {
            form.transform(data => ({ ...data, _method: 'put' })).post(
                route('sumber-daya.panduan-kp.update', form.id),
                {
                    forceFormData: true,
                    onSuccess: () => {
                        isFormModalOpen.value = false
                    },
                },
            )
            return
        }

        form.post(route('sumber-daya.panduan-kp.store'), {
            forceFormData: true,
            onSuccess: () => {
                isFormModalOpen.value = false
                form.reset()
            },
        })
    }

    const confirmDelete = (id: number) => {
        deleteId.value = id
        isDeleteModalOpen.value = true
    }

    const destroy = () => {
        if (deleteId.value === null) return

        router.delete(route('sumber-daya.panduan-kp.destroy', deleteId.value), {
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
        isFormModalOpen,
        isDeleteModalOpen,
        openCreateModal,
        openEditModal,
        save,
        confirmDelete,
        destroy,
    }
}
