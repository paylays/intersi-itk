/**
 * Composable untuk format tanggal yang konsisten di seluruh aplikasi.
 * Menghilangkan duplikasi formatDate di setiap Page.
 */
export function useFormatDate() {
    /**
     * Format tanggal ke format Indonesia penuh (contoh: "12 Maret 2026")
     */
    const formatDate = (dateString: string | null | undefined): string => {
        if (!dateString) return '-'
        return new Date(dateString).toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
        })
    }

    /**
     * Format tanggal ke format pendek (contoh: "12 Mar 2026")
     */
    const formatDateShort = (dateString: string | null | undefined): string => {
        if (!dateString) return '-'
        return new Date(dateString).toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
        })
    }

    /**
     * Format tanggal dengan waktu (contoh: "12 Mar 2026, 14:30")
     */
    const formatDateTime = (dateString: string | null | undefined): string => {
        if (!dateString) return '-'
        return new Date(dateString).toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        })
    }

    /** Helper untuk parse string tanggal ke Date object local */
    const parseDateLocal = (dateStr: string): Date => {
        // Jika format YYYY-MM-DD, parse manual untuk menghindari shift UTC
        const match = dateStr.match(/^(\d{4})-(\d{2})-(\d{2})$/)
        if (match) {
            const [, year, month, day] = match.map(Number)
            return new Date(year, month - 1, day)
        }
        return new Date(dateStr)
    }

    /** Cek apakah tanggal sekarang berada di antara start dan end */
    const isDateActive = (
        start: string | null,
        end: string | null,
    ): boolean => {
        if (!start || !end) return false
        const now = new Date()
        now.setHours(0, 0, 0, 0)
        const s = parseDateLocal(start)
        s.setHours(0, 0, 0, 0)
        const e = parseDateLocal(end)
        e.setHours(23, 59, 59, 999)
        return now >= s && now <= e
    }

    /** Cek apakah tanggal end sudah lewat */
    const isDatePast = (end: string | null): boolean => {
        if (!end) return false
        const now = new Date()
        now.setHours(0, 0, 0, 0)
        const e = parseDateLocal(end)
        e.setHours(23, 59, 59, 999)
        return now > e
    }

    /** Cek apakah tanggal start belum tiba */
    const isDateFuture = (start: string | null): boolean => {
        if (!start) return false
        const now = new Date()
        now.setHours(0, 0, 0, 0)
        const s = parseDateLocal(start)
        s.setHours(0, 0, 0, 0)
        return now < s
    }

    return {
        formatDate,
        formatDateShort,
        formatDateTime,
        isDateActive,
        isDatePast,
        isDateFuture,
    }
}
