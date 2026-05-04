import { ref } from "vue";
import { useForm, router } from "@inertiajs/vue3";
import { Jadwal } from "@/types";

export function useJadwalActions(formModal: any, deleteModal: any) {
    const isEditing = ref(false);
    const modalTitle = ref("");
    const deleteId = ref<number | null>(null);

    const form = useForm({
        id: null as number | null,
        periode_id: null as number | null,
        jenis_jadwal: "",
        tgl_buka: "",
        tgl_tutup: "",
        status_jadwal: "nonaktif",
    });

    const openCreateModal = (periodeId: number) => {
        isEditing.value = false;
        modalTitle.value = "Tambah Jadwal";
        form.clearErrors();
        form.reset();
        form.periode_id = periodeId;
        formModal.openModal("jadwalModal");
    };

    const openEditModal = (jadwal: Jadwal) => {
        isEditing.value = true;
        modalTitle.value = "Edit Jadwal";
        form.clearErrors();

        form.id = jadwal.id;
        form.periode_id = jadwal.periode_id;
        form.jenis_jadwal = jadwal.jenis_jadwal;
        form.tgl_buka = jadwal.tgl_buka || "";
        form.tgl_tutup = jadwal.tgl_tutup || "";
        form.status_jadwal = jadwal.status_jadwal as any;

        formModal.openModal("jadwalModal");
    };

    const save = () => {
        if (isEditing.value && form.id) {
            form.put(route("periode.jadwal.update", form.id), {
                onSuccess: () => formModal.closeModal("jadwalModal"),
            });
        } else {
            form.post(route("periode.jadwal.store"), {
                onSuccess: () => {
                    formModal.closeModal("jadwalModal");
                    form.reset();
                },
            });
        }
    };

    const confirmDelete = (id: number) => {
        deleteId.value = id;
        deleteModal.openModal("deleteJadwalModal");
    };

    const destroy = () => {
        if (deleteId.value === null) return;

        router.delete(route("periode.jadwal.destroy", deleteId.value), {
            onSuccess: () => {
                deleteModal.closeModal("deleteJadwalModal");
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
