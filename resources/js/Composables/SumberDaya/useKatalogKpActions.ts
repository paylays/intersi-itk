import { ref } from 'vue'
import { router, useForm } from '@inertiajs/vue3'

type KatalogKpItem = {
    id: number
    status: string
}

export function useKatalogKpActions() {
    const isFormModalOpen = ref(false)
    const isDeleteModalOpen = ref(false)
    const isImportModalOpen = ref(false)
    const modalTitle = ref('')
    const deleteId = ref<number | null>(null)

    const form = useForm({
        id: null as number | null,
        status: 'published',
    })

    const importForm = useForm({
        file: null as File | null,
    })

    const openEditModal = (katalog: KatalogKpItem) => {
        modalTitle.value = 'Edit Katalog KP'
        form.clearErrors()

        form.id = katalog.id
        form.status = katalog.status

        isFormModalOpen.value = true
    }

    const save = () => {
        if (!form.id) return

        form.put(route('sumber-daya.katalog-kp.update', form.id), {
            onSuccess: () => {
                isFormModalOpen.value = false
            },
        })
    }

    const confirmDelete = (id: number) => {
        deleteId.value = id
        isDeleteModalOpen.value = true
    }

    const destroy = () => {
        if (deleteId.value === null) return

        router.delete(route('sumber-daya.katalog-kp.destroy', deleteId.value), {
            onSuccess: () => {
                isDeleteModalOpen.value = false
                deleteId.value = null
            },
        })
    }

    const sync = () => {
        router.post(route('sumber-daya.katalog-kp.sync'))
    }

    const importExcel = (file: File | null) => {
        if (!file) return

        importForm.clearErrors()
        importForm.file = file

        importForm.post(route('sumber-daya.katalog-kp.import'), {
            forceFormData: true,
            onFinish: () => {
                importForm.reset('file')
            },
        })
    }

    const openImportModal = () => {
        importForm.reset()
        importForm.clearErrors()
        isImportModalOpen.value = true
    }

    const submitImport = () => {
        importForm.post(route('sumber-daya.katalog-kp.import'), {
            onSuccess: () => {
                isImportModalOpen.value = false
                importForm.reset()
            },
        })
    }

    return {
        form,
        importForm,
        modalTitle,
        isFormModalOpen,
        isDeleteModalOpen,
        isImportModalOpen,
        openEditModal,
        openImportModal,
        save,
        confirmDelete,
        destroy,
        sync,
        importExcel,
        submitImport,
    }
}
