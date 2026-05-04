import { reactive } from 'vue'

export interface MenuChildItem {
    child?: string
    to?: string
}
export interface SubMenuItem {
    menu?: string
    to?: string
    className?: string
    subMenuDownItems?: MenuChildItem[]
}

export interface MenuItem {
    icons?: string
    title?: string
    className?: string
    to?: string
    subMenuItems?: SubMenuItem[]
}

// Menu Khusus Mahasiswa
const mahasiswaMenu: MenuItem[] = [
    {
        icons: 'flaticon-home',
        title: 'Dashboard',
        to: '/dashboard',
    },
    { title: 'Kerja Praktik', className: 'menu-title' },
    {
        icons: 'flaticon-document',
        title: 'Pengajuan',
        className: 'sub-menu',
        subMenuItems: [
            { menu: 'Pendaftaran KP', to: '/kp/pendaftaran' },
            { menu: 'Surat Permohonan KP', to: '/kp/surat-permohonan' },
            {
                menu: 'Seminar Hasil KP',
                to: '/pendaftaran-seminar-hasil-kp',
            },
        ],
    },
    {
        icons: 'flaticon-user-1',
        title: 'Bimbingan',
        to: '/bimbingan',
    },
    { title: 'Lainnya', className: 'menu-title' },
    {
        icons: 'flaticon-notes',
        title: 'Panduan KP',
        to: '/panduan-kp',
    },
    {
        icons: 'flaticon-hard-drive',
        title: 'Katalog KP',
        to: '/katalog-kp',
    },
]

// Menu Khusus Dosen
const dosenMenu: MenuItem[] = [
    {
        icons: 'flaticon-home',
        title: 'Dashboard',
        to: '/dashboard',
    },
    { title: 'Kerja Praktik', className: 'menu-title' },
    {
        icons: 'flaticon-user-1',
        title: 'Bimbingan',
        to: '/verifikasi/bimbingan',
    },
    {
        icons: 'flaticon-document',
        title: 'Dokumen',
        to: '/kp/verifikasi/dokumen',
    },
    {
        icons: 'flaticon-document',
        title: 'Seminar Hasil KP',
        to: '/pendaftaran-seminar-hasil-kp/list',
    },
    { title: 'Lainnya', className: 'menu-title' },
    {
        icons: 'flaticon-notes',
        title: 'Panduan KP',
        to: '/panduan-kp',
    },
    {
        icons: 'flaticon-hard-drive',
        title: 'Katalog KP',
        to: '/katalog-kp',
    },
]

// Menu Khusus Koorpro
const koorproMenu: MenuItem[] = [
    {
        icons: 'flaticon-home',
        title: 'Dashboard',
        to: '/dashboard',
    },
    { title: 'Manajemen KP', className: 'menu-title' },
    {
        icons: 'flaticon-calendar',
        title: 'Periode & Jadwal',
        to: '/kp/periode',
    },
    {
        icons: 'flaticon-registration',
        title: 'Verifikasi Pengajuan',
        className: 'sub-menu',
        subMenuItems: [
            {
                menu: 'Pendaftaran KP',
                to: '/kp/verifikasi/pendaftaran',
            },
            {
                menu: 'Penetapan Pembimbing',
                to: '/penentuan-pembimbing',
            },
            {
                menu: 'Surat Permohonan KP',
                to: '/kp/verifikasi/surat-permohonan',
            },
            {
                menu: 'Seminar Hasil KP',
                to: '/verifikasi/pendaftaran-seminar-hasil-kp',
            },
        ],
    },
    {
        icons: 'flaticon-document',
        title: 'Dokumen',
        to: '/kp/verifikasi/dokumen',
    },
    {
        icons: 'flaticon-exam',
        title: 'Penilaian',
        className: 'sub-menu',
        subMenuItems: [
            { menu: 'Nilai KP', to: '/kp/penilaian' },
            { menu: 'Konversi Magang KP', to: '/konversi-magang-kp' },
        ],
    },
    {
        icons: 'flaticon-user-1',
        title: 'Bimbingan',
        to: '/verifikasi/bimbingan',
    },
    { title: 'Lainnya', className: 'menu-title' },
    {
        icons: 'flaticon-grid',
        title: 'Data User',
        className: 'sub-menu',
        subMenuItems: [
            { menu: 'Dosen', to: '/data/dosen' },
            { menu: 'Mahasiswa', to: '/data/mahasiswa' },
        ],
    },
    {
        icons: 'flaticon-notes',
        title: 'Panduan KP',
        to: '/panduan-kp',
    },
    {
        icons: 'flaticon-hard-drive',
        title: 'Katalog KP',
        to: '/katalog-kp',
    },
]

// Menu Khusus Tendik
const tendikMenu: MenuItem[] = [
    {
        icons: 'flaticon-home',
        title: 'Dashboard',
        to: '/dashboard',
    },
    { title: 'Manajemen KP', className: 'menu-title' },
    {
        icons: 'flaticon-calendar',
        title: 'Periode & Jadwal',
        to: '/kp/periode',
    },
    {
        icons: 'flaticon-registration',
        title: 'Data Pengajuan',
        className: 'sub-menu',
        subMenuItems: [
            {
                menu: 'Pendaftaran KP',
                to: '/kp/verifikasi/pendaftaran',
            },
            {
                menu: 'Surat Permohonan KP',
                to: '/kp/verifikasi/surat-permohonan',
            },
            {
                menu: 'Seminar Hasil KP',
                to: '/verifikasi/pendaftaran-seminar-hasil-kp',
            },
        ],
    },
    {
        icons: 'flaticon-exam',
        title: 'Penilaian',
        className: 'sub-menu',
        subMenuItems: [
            { menu: 'Nilai KP', to: '/kp/penilaian' },
            { menu: 'Konversi Magang KP', to: '/konversi-magang-kp' },
        ],
    },
    { title: 'Lainnya', className: 'menu-title' },
    {
        icons: 'flaticon-notes',
        title: 'Panduan KP',
        to: '/panduan-kp',
    },
    {
        icons: 'flaticon-hard-drive',
        title: 'Katalog KP',
        to: '/katalog-kp',
    },
]

export const getMenuList = (roles: string[]): MenuItem[] => {
    const safeRoles = roles.map(r => r.toLowerCase())

    if (safeRoles.includes('koorpro')) {
        return koorproMenu
    }

    if (safeRoles.includes('tendik')) {
        return tendikMenu
    }

    if (safeRoles.includes('dosen')) {
        return dosenMenu
    }

    if (safeRoles.includes('mahasiswa')) {
        return mahasiswaMenu
    }

    return []
}
