import { ref } from "vue";

export function useModal() {
    const modalInstance = ref<any>(null);

    const openModal = (modalId: string) => {
        const bs = (window as any).bootstrap;

        if (!bs) {
            console.error("Bootstrap JS not loaded!");
            return;
        }

        const modalEl = document.getElementById(modalId);
        if (modalEl) {
            modalInstance.value =
                bs.Modal.getInstance(modalEl) || new bs.Modal(modalEl);
            modalInstance.value.show();
        } else {
            console.error(`Modal element with ID '${modalId}' not found.`);
        }
    };

    const closeModal = (modalId: string) => {
        const bs = (window as any).bootstrap;
        const modalEl = document.getElementById(modalId);

        if (modalEl && bs) {
            const modal = bs.Modal.getInstance(modalEl);
            if (modal) {
                modal.hide();
            } else {
                const closeBtn = modalEl.querySelector(
                    ".btn-close",
                ) as HTMLElement;
                if (closeBtn) closeBtn.click();
            }
        }
    };

    return { openModal, closeModal };
}
