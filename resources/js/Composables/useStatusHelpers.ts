/**
 * Mapping warna status untuk Badge component (TailAdmin standard).
 * Menghilangkan duplikasi getBadgeVariant / getVerificationVariant di setiap Page.
 */

export type BadgeColor =
    | 'primary'
    | 'success'
    | 'error'
    | 'warning'
    | 'info'
    | 'light'
    | 'dark'

/**
 * Map dari backend status_color ke Badge color yang didukung TailAdmin.
 * Mengonversi 'danger' -> 'error' dan 'secondary' -> 'info'.
 */
export function mapStatusColor(color: string | undefined): BadgeColor {
    const map: Record<string, BadgeColor> = {
        success: 'success',
        primary: 'primary',
        warning: 'warning',
        danger: 'error',
        error: 'error',
        info: 'info',
        secondary: 'info',
        dark: 'dark',
        light: 'light',
    }
    return map[color || ''] || 'primary'
}

/**
 * Alias untuk mapStatusColor agar lebih deskriptif di komponen TailAdmin.
 */
export const mapTailAdminColor = mapStatusColor

/**
 * Variant untuk status pendaftaran KP (MENUNGGU_VERIFIKASI, LOLOS_VERIFIKASI, GAGAL_VERIFIKASI).
 */
export function getVerificationVariant(status: string): BadgeColor {
    const s = status?.toUpperCase()
    switch (s) {
        case 'LOLOS_VERIFIKASI':
            return 'success'
        case 'GAGAL_VERIFIKASI':
            return 'error'
        case 'MENUNGGU_VERIFIKASI':
            return 'warning'
        default:
            return 'info'
    }
}

/**
 * Label untuk status pendaftaran KP.
 */
export function getVerificationLabel(status: string): string {
    const s = status?.toUpperCase()
    switch (s) {
        case 'MENUNGGU_VERIFIKASI':
            return 'Menunggu Verifikasi'
        case 'LOLOS_VERIFIKASI':
            return 'Lolos Verifikasi'
        case 'GAGAL_VERIFIKASI':
            return 'Gagal Verifikasi'
        default:
            return status
    }
}

/**
 * Variant untuk status KP (LULUS_KP, TIDAK_LULUS_KP, BELUM_KP).
 */
export function getStatusKpVariant(statusKp: string | undefined): BadgeColor {
    switch (statusKp) {
        case 'LULUS_KP':
            return 'success'
        case 'TIDAK_LULUS_KP':
            return 'warning'
        default:
            return 'light'
    }
}

/**
 * Label untuk status KP.
 */
export function getStatusKpLabel(statusKp: string | undefined): string {
    switch (statusKp) {
        case 'LULUS_KP':
            return 'Lulus KP'
        case 'TIDAK_LULUS_KP':
            return 'Tidak Lulus KP'
        default:
            return 'Belum KP'
    }
}

/**
 * Variant untuk status surat permohonan KP (DITERIMA, DITOLAK, MENUNGGU_VERIFIKASI).
 */
export function getSuratVariant(status: string): BadgeColor {
    switch (status) {
        case 'DITERIMA':
            return 'success'
        case 'DITOLAK':
            return 'error'
        case 'MENUNGGU_VERIFIKASI':
            return 'warning'
        default:
            return 'info'
    }
}

/**
 * Label untuk status surat permohonan KP.
 */
export function getSuratLabel(status: string): string {
    switch (status) {
        case 'MENUNGGU_VERIFIKASI':
            return 'Menunggu Verifikasi'
        case 'DITERIMA':
            return 'Diterima'
        case 'DITOLAK':
            return 'Ditolak'
        default:
            return status
    }
}

/**
 * Status verifikasi dokumen (dosen/koorpro approval).
 */
export function getDocApprovalVariant(status: string | undefined): BadgeColor {
    return status === 'approved' ? 'success' : 'warning'
}

export function getDocApprovalLabel(status: string | undefined): string {
    return status === 'approved' ? 'Disetujui' : 'Menunggu'
}

/**
 * Status verifikasi dokumen (dosen/koorpro approval) — legacy helper (raw class).
 */
export function getDocVerifyBadge(status: string | undefined): {
    class: string
    label: string
} {
    if (status === 'approved') {
        return { class: 'badge-success light', label: 'Disetujui' }
    }
    return { class: 'badge-warning light', label: 'Menunggu' }
}

/**
 * Icon & title untuk status verifikasi dokumen (proposal/laporan).
 */
export function getDocVerifyIcon(
    doc: { status_dosen?: string; status_koorpro?: string } | null,
): { icon: string; title: string } {
    if (!doc) return { icon: '', title: '' }

    const dosen = doc.status_dosen
    const koorpro = doc.status_koorpro

    if (dosen !== 'approved' && koorpro !== 'approved') {
        return {
            icon: 'la-hourglass-solid text-warning me-1',
            title: 'Menunggu Persetujuan Dosen & Koorpro',
        }
    }
    if (dosen === 'approved' && koorpro !== 'approved') {
        return {
            icon: 'la-hourglass-solid text-warning me-1',
            title: 'Menunggu Persetujuan Koorpro',
        }
    }
    return {
        icon: 'hi-solid-check-circle text-success me-1',
        title: 'Persetujuan Selesai',
    }
}

/**
 * Icon & title untuk status pendaftaran Seminar Hasil KP.
 */
export function getSemhasStatus(
    pendaftaran: { id: number; status: string } | null | undefined,
): { icon: string; title: string } {
    if (!pendaftaran) {
        return {
            icon: 'hi-solid-x text-error-500 me-1',
            title: 'Belum Mendaftar Semhas KP',
        }
    }
    return {
        icon: 'hi-solid-check-circle text-success me-1',
        title: 'Telah Mendaftar Semhas KP',
    }
}

/**
 * Mapping status ke nama icon (oh-vue-icons).
 */
export function getStatusIcon(status: string | undefined): string {
    if (!status) return 'la-hour-glass-solid'

    const s = status.toUpperCase()

    switch (s) {
        // Pendaftaran KP & Surat
        case 'LOLOS_VERIFIKASI':
        case 'DITERIMA':
        case 'LULUS_KP':
        case 'APPROVED':
            return 'la-check-circle-solid'

        case 'GAGAL_VERIFIKASI':
        case 'DITOLAK':
        case 'TIDAK_LULUS_KP':
            return 'la-times-circle-solid'

        case 'MENUNGGU_VERIFIKASI':
        case 'BELUM_KP':
            return 'la-hourglass-solid'

        default:
            return 'la-hourglass-solid'
    }
}
