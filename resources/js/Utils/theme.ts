import { ref } from "vue";

const THEME_KEY = "theme_version";
export const currentTheme = ref(localStorage.getItem(THEME_KEY) || "light");

export function initTheme() {
    // Jalankan ini sekali saat aplikasi mounting
    applyTheme(currentTheme.value);
}

export function toggleTheme(mode: "light" | "dark") {
    currentTheme.value = mode;
    localStorage.setItem(THEME_KEY, mode);
    applyTheme(mode);
}

function applyTheme(mode: string) {
    // Set atribut ke body (untuk CSS Dashboard & Login)
    document.body.setAttribute("data-theme-version", mode);

    // Opsional: Trigger event custom jika ada komponen non-Vue yang butuh tahu (misal Three.js)
    window.dispatchEvent(new CustomEvent("theme-changed", { detail: mode }));
}
