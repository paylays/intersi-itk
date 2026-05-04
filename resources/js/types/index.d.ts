export interface Role {
    id?: number
    name: string
    guard_name?: string
}

export interface User {
    id: number
    name: string
    username: string
    email: string
    photo?: string
    email_verified_at?: string
    roles?: Role[]
    mahasiswa?: Mahasiswa
    dosen?: Dosen
}

export interface Dosen {
    id: number
    nama_dosen: string
    nip: string
    prodi: string
    asal_instansi: string
    is_eksternal?: boolean
    jabatan_akademik: string
    email: string
    photo?: string | null
    user?: User
    created_at?: string
    updated_at?: string
}

export interface Mahasiswa {
    id: number
    nama: string
    nim: string
    email: string
    nomor_telepon: string
    user?: User
    created_at?: string
    updated_at?: string
}

export interface Jadwal {
    id: number
    periode_id: number
    jenis_jadwal: string
    tgl_buka: string | null
    tgl_tutup: string | null
    status_jadwal: 'aktif' | 'nonaktif'
    is_active?: boolean
    created_at?: string
    updated_at?: string
}

export interface Periode {
    id: number
    tahun_akademik: string
    semester: 'ganjil' | 'genap'
    status_periode: 'aktif' | 'nonaktif'
    nama_periode?: string
    jadwal_kps?: Jadwal[]
    created_at?: string
    updated_at?: string
}

export interface JadwalInfo {
    status: boolean
    message?: string
    jadwal?: Jadwal | null
    periode?: Periode | null
}

export interface KpCase {
    id: number
    periode_id: number
    mahasiswa_id: number
    dosen_id?: number | null
    mitra_final?: string | null
    status_kp: 'BELUM_KP' | 'LULUS_KP' | 'TIDAK_LULUS_KP'
    periode?: Periode
    mahasiswa?: Mahasiswa
    dosen?: Dosen
    created_at?: string
    updated_at?: string
}

export interface PendaftaranKp {
    id: number
    kp_case_id?: number
    sks_lulus: string | number
    nama_mitra: string
    alamat_mitra: string
    jenis_bidang: string
    status: 'MENUNGGU_VERIFIKASI' | 'LOLOS_VERIFIKASI' | 'GAGAL_VERIFIKASI'
    status_label?: string
    status_color?: string
    catatan_penolakan?: string | null
    can_edit?: boolean
    can_delete?: boolean
    created_at?: string
    updated_at?: string
}

export interface PendaftaranSeminarHasilKp {
    id: number
    kp_case_id?: number
    judul_kp: string
    file_laporan_kp_path?: string | null
    form_kp002_path?: string | null
    form_kp003_path?: string | null
    form_kp004_path?: string | null
    form_kp007_path?: string | null
    surat_selesai_kp_path?: string | null
    sertifikat_selesai_kp_path?: string | null
    surat_publikasi_path?: string | null
    surat_orisinalitas_path?: string | null
    status: 'MENUNGGU_VERIFIKASI' | 'LOLOS_VERIFIKASI' | 'GAGAL_VERIFIKASI'
    status_label?: string
    status_color?: string
    catatan_penolakan?: string | null
    can_edit?: boolean
    can_delete?: boolean
    is_active?: boolean
    created_at?: string
    updated_at?: string
}

export interface PeriodeOption {
    id: number
    tahun_akademik: string
    semester: string
    label: string
    is_active: boolean
}

export interface MahasiswaBimbinganItem {
    id: number
    kp_case_id: number
    mitra_awal: string
    nama_mitra?: string
    jenis_bidang: string
    status_label?: string
    status_color?: string
    mahasiswa: Mahasiswa
    periode: Periode
    proposal_kp?: {
        id: number
        status_dosen: string
        status_koorpro: string
        file_path?: string
        created_at?: string
    } | null
    laporan_kp?: {
        id: number
        status_dosen: string
        status_koorpro: string
        file_path?: string
        created_at?: string
    } | null
    pendaftaran_semhas_kp?: {
        id: number
        status: 'MENUNGGU_VERIFIKASI' | 'LOLOS_VERIFIKASI' | 'GAGAL_VERIFIKASI'
    } | null
}

export interface KpActivity {
    id: number
    activity_type: string
    action: string
    description: string
    metadata: Record<string, any>
    actor_name: string
    actor_photo: string | null
    status_color: string
    formatted_time: string
    formatted_date: string
    time_ago: string
    is_read: boolean
}

export type StatusPanduanKp = 'draft' | 'published' | 'archived'

export interface PanduanKp {
    id: number
    judul: string
    file_path?: string | null
    file_url?: string | null
    status: StatusPanduanKp
    status_label?: string
    published_at?: string | null
    created_at?: string
    updated_at?: string
}

export type StatusKatalogKp = 'published' | 'archived'

export interface KatalogKp {
    id: number
    kp_case_id: number
    mahasiswa_id: number
    nama_mahasiswa: string
    nim: string
    mitra_kp?: string | null
    judul_kp: string
    jenis_bidang?: string | null
    status: StatusKatalogKp
    status_label?: string
    synced_at?: string | null
    created_at?: string
    updated_at?: string
}

export interface PengajuanMitraKp {
    id: number
    kp_case_id: number
    nama_mitra: string
    alamat_mitra: string
    status_penerimaan: 'pending' | 'accepted' | 'rejected'
    created_at?: string
    updated_at?: string
}

export type StatusSuratPermohonanKp =
    | 'MENUNGGU_VERIFIKASI'
    | 'DITERIMA'
    | 'DITOLAK'

export interface SuratPermohonanKp {
    id: number
    kp_case_id: number
    pengajuan_mitra_kp_id?: number | null
    pengajuanMitraKp?: PengajuanMitraKp | null
    nama_mitra_permohonan_kp?: string | null
    alamat_mitra_permohonan_kp?: string | null
    sks_lulus?: string | number | null
    status: StatusSuratPermohonanKp
    catatan_penolakan?: string | null
    form_kp001_path?: string | null
    transkrip_nilai_path?: string | null
    proposal_kp_path?: string | null
    screenshot_persetujuan_mitra_path?: string | null
    surat_permohonan_kp_path?: string | null
    nomor_surat?: string | null
    surat_pengantar_kp_path?: string | null
    nomor_surat_pengantar?: string | null
    is_pengantar_requested?: boolean
    is_active?: boolean
    created_at?: string
    updated_at?: string
}

export interface ProposalKp {
    id: number
    kp_case_id: number
    pengajuan_mitra_kp_id?: number | null
    pengajuanMitraKp?: PengajuanMitraKp | null
    file_path: string
    file_url?: string
    status_dosen: 'pending' | 'approved' | 'rejected'
    status_koorpro: 'pending' | 'approved' | 'rejected'
    dosen_verified_at?: string | null
    koorpro_verified_at?: string | null
    is_active?: boolean
    submitted_at?: string
    created_at?: string
    updated_at?: string
    // Data mitra dari relasi
    nama_mitra?: string | null
    alamat_mitra?: string | null
    status_penerimaan?: string | null
}

export interface DefaultMitraKp {
    nama_mitra: string | null
    alamat_mitra: string | null
    sks_lulus: string | number | null
}

export interface Bimbingan {
    id: number
    kp_case_id: number
    tanggal_bimbingan: string
    tanggal_bimbingan_formatted: string
    rangkuman: string
    keterangan: string | null
    status: 'menunggu_persetujuan' | 'disetujui'
    status_label: string
    status_color: string
    can_edit: boolean
    can_delete: boolean
    created_at: string
    updated_at: string
}

export type PageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    auth: {
        user: User
        roles?: string[]
    }
    flash: {
        success?: string
        error?: string
        message?: string
    }
}
