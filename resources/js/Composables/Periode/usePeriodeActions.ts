import { ref } from "vue";
import { useForm, router } from "@inertiajs/vue3";
import { Periode } from "@/types";

export function usePeriodeActions(formModal: any, deleteModal: any) {
    const isEditing = ref(false);
    const modalTitle = ref("");
    const deleteId = ref<number | null>(null);

    const form = useForm({
        id: null as number | null,
        tahun_akademik: "",
        semester: "ganjil", // Default value
        status_periode: "nonaktif", // Default value
    });

    const openCreateModal = () => {
        isEditing.value = false;
        modalTitle.value = "Tambah Periode";
        form.clearErrors();
        form.reset();
        formModal.openModal("baseModal");
    };

    const openEditModal = (periode: Periode) => {
        isEditing.value = true;
        modalTitle.value = "Edit Periode";
        form.clearErrors();

        form.id = periode.id;
        form.tahun_akademik = periode.tahun_akademik;
        // Casting ke any jika type enum di frontend strict string
        form.semester = periode.semester as any;
        form.status_periode = periode.status_periode as any;

        formModal.openModal("baseModal");
    };

    const save = () => {
        if (isEditing.value && form.id) {
            form.put(route("periode.update", form.id), {
                onSuccess: () => formModal.closeModal("baseModal"),
            });
        } else {
            form.post(route("periode.store"), {
                onSuccess: () => {
                    formModal.closeModal("baseModal");
                    form.reset();
                },
            });
        }
    };

    const confirmDelete = (id: number) => {
        deleteId.value = id;
        deleteModal.openModal("deleteModal");
    };

    const destroy = () => {
        if (deleteId.value === null) return;

        router.delete(route("periode.destroy", deleteId.value), {
            onSuccess: () => {
                deleteModal.closeModal("deleteModal");
                deleteId.value = null;
            },
        });
    };

    return {
        form,
        isEditing,
        modalTitle,
        deleteId,
        openCreateModal,
        openEditModal,
        save,
        confirmDelete,
        destroy,
    };
}
