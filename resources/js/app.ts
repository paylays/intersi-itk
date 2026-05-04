import './bootstrap'

import '../css/app.css'

// Library Vue
// import 'vue3-colorpicker/style.css'
// import 'lightgallery/css/lightgallery.css'
// import 'lightgallery/css/lg-thumbnail.css'
// import 'lightgallery/css/lg-zoom.css'
// import 'vue-select/dist/vue-select.css'
// import 'sweetalert2/dist/sweetalert2.min.css'
// import 'vue3-toastify/dist/index.css'
// import '@vuepic/vue-datepicker/dist/main.css'

import { createInertiaApp } from '@inertiajs/vue3'
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers'
import { createApp, DefineComponent, h } from 'vue'
import { ZiggyVue } from '../../vendor/tightenco/ziggy'
import { createPinia } from 'pinia'

import { initTheme } from '@/Utils/theme'
import { OhVueIcon, addIcons } from 'oh-vue-icons'
import {
    HiSolidCube,
    HiSolidChartBar,
    HiSolidUserGroup,
    HiSolidCog,
    HiSolidHome,
    HiSolidArrowLeft,
    HiSolidPlus,
    HiSolidRefresh,
    HiSolidUpload,
    HiSolidDownload,
    HiSolidInformationCircle,
    HiSolidCheckCircle,
    HiSolidOfficeBuilding,
    HiSolidCalendar,
    HiSolidEye,
    HiSolidX,
    HiSolidTrash,
    HiSolidEyeOff,
    HiSolidUsers,
    HiSolidPaperClip,
    HiSolidPencil,
    HiSolidSearch,
    HiSolidDocumentText,
    HiSolidFolder,
    HiSolidAcademicCap,
    HiSolidExclamationCircle,
    HiSolidIdentification,
    HiSolidSave,
    HiSolidClock,
    HiSolidClipboardList,
    HiSolidCheck,
    HiSolidLocationMarker,
    HiSolidBan,
    HiSolidUser,
    HiSolidPaperAirplane,
    HiSolidLockClosed,
    HiSolidBadgeCheck,
    HiSolidXCircle,
    HiPencilAlt,
    HiSolidMail,
    HiSolidPresentationChartBar,
    HiSolidBookOpen,
    HiSolidChevronRight,
} from 'oh-vue-icons/icons/hi'
import {
    LaHourglassSolid,
    LaCheckCircleSolid,
    LaTimesCircleSolid,
} from 'oh-vue-icons/icons/la'
import {
    BiFileEarmarkPdfFill,
    BiFileEarmarkPdf,
    BiDot,
    BiFileEarmarkExcelFill,
    BiBook,
    BiArrowLeftRight,
} from 'oh-vue-icons/icons/bi'
import { FaRegularEdit, FaSpinner, FaUserTie } from 'oh-vue-icons/icons/fa'

addIcons(
    HiSolidCube,
    HiSolidChartBar,
    HiSolidUserGroup,
    HiSolidCog,
    HiSolidHome,
    HiSolidArrowLeft,
    HiSolidPlus,
    HiSolidRefresh,
    HiSolidUpload,
    HiSolidDownload,
    HiSolidInformationCircle,
    HiSolidCheckCircle,
    HiSolidOfficeBuilding,
    HiSolidCalendar,
    HiSolidEye,
    HiSolidEyeOff,
    HiSolidX,
    HiSolidTrash,
    HiSolidUsers,
    HiSolidLocationMarker,
    HiSolidPaperClip,
    HiSolidPencil,
    HiSolidSearch,
    HiSolidDocumentText,
    HiSolidFolder,
    HiSolidAcademicCap,
    HiSolidExclamationCircle,
    HiSolidIdentification,
    HiSolidSave,
    HiSolidClock,
    HiSolidClipboardList,
    HiSolidCheck,
    HiSolidBan,
    HiSolidUser,
    HiSolidPaperAirplane,
    HiSolidLockClosed,
    HiSolidBadgeCheck,
    HiSolidXCircle,
    HiPencilAlt,
    LaHourglassSolid,
    LaCheckCircleSolid,
    LaTimesCircleSolid,
    BiFileEarmarkPdfFill,
    BiFileEarmarkPdf,
    BiDot,
    BiFileEarmarkExcelFill,
    BiBook,
    BiArrowLeftRight,
    FaRegularEdit,
    FaSpinner,
    FaUserTie,
    HiSolidMail,
    HiSolidPresentationChartBar,
    HiSolidBookOpen,
    HiSolidChevronRight,
)

const appName = import.meta.env.VITE_APP_NAME || 'SIM KP'
const pinia = createPinia()

createInertiaApp({
    title: title => `${title} - ${appName}`,
    resolve: name =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob<DefineComponent>('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        initTheme()
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .use(pinia)
            .component('v-icon', OhVueIcon)
            .mount(el)
    },
    progress: {
        color: '#4B5563',
    },
})
