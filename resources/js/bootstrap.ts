import axios from "axios";

// 1. Import SEMUA dari bootstrap sebagai object
import * as bootstrap from "bootstrap";

// 2. Assign ke window agar bisa diakses global (oleh useModal.ts dll)
(window as any).bootstrap = bootstrap;

window.axios = axios;
window.axios.defaults.headers.common["X-Requested-With"] = "XMLHttpRequest";
