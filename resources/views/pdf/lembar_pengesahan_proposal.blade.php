<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Lembar Pengesahan Proposal KP</title>
    <style>
        /* 1. Page Size & Margins */
        @page {
            size: A4;
            margin-top: 3cm;
            margin-bottom: 3cm;
            margin-left: 4cm;
            margin-right: 3cm;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            line-height: 1.15; /* Single Spacing */
            color: #000;
        }

        /* Utilities */
        .text-center { text-align: center; }
        .text-bold { font-weight: bold; }
        .text-uppercase { text-transform: uppercase; }
        .text-underline { text-decoration: underline; }
        
        /* Spacing Rows (empty lines) */
        .spacer {
            height: 12pt; /* Sama dengan font size */
            display: block;
        }

        /* Specific Font Sizes */
        .fs-14 { font-size: 14pt; }
        .fs-12 { font-size: 12pt; }

        /* Signature Table */
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12pt;
        }
        .signature-table td {
            vertical-align: top;
            text-align: center;
            width: 50%;
            padding: 0;
        }

        /* Container untuk membungkus jabatan agar sejajar di atas */
        .title-box {
            height: 3.5em; /* Cukup untuk menampung max 3 baris teks jabatan */
            display: block;
        }

        .signature-box {
            height: 4cm; /* Setara dengan ~8-9 baris text (spacer) */
            display: flex;
            align-items: flex-end; /* Tanda tangan menempel ke bawah mendekati nama */
            justify-content: center;
            width: 100%;
            /* border: 1px dashed #ccc; */ /* Uncomment untuk debug area */
        }

        .signature-img {
            max-height: 3cm; /* Maksimal tinggi gambar */
            max-width: 80%;  /* Maksimal lebar gambar */
            object-fit: contain;
        }
        .student-info-table {
            width: 100%;
            margin: 0 auto;
        }
    </style>
</head>
<body>

    @php
        // LOGIKA PERIODE
        // Asumsi format $periode->tahun_akademik adalah "2025/2026"
        $ta_parts = explode('/', $periode->tahun_akademik);
        $tahun_mulai = $ta_parts[0] ?? date('Y');
        $tahun_selesai = $ta_parts[1] ?? date('Y');
        
        // PERBAIKAN DI SINI: Akses properti ->value karena ini Enum
        // Kita cek dulu apakah dia object Enum atau string biasa (untuk jaga-jaga)
        $semester_value = $periode->semester instanceof \App\Enums\Semester 
            ? $periode->semester->value 
            : $periode->semester;
            
        $semester_text = strtolower($semester_value);
        $periode_string = "";

        if ($semester_text == 'ganjil') {
            // Rule 1: DESEMBER TAHUN_AWAL - FEBRUARI TAHUN_AKHIR
            $periode_string = "PERIODE DESEMBER $tahun_mulai - FEBRUARI $tahun_selesai";
        } elseif ($semester_text == 'genap') {
            // Rule 2: JUNI TAHUN_AKHIR - AGUSTUS TAHUN_AKHIR
            $periode_string = "PERIODE JUNI $tahun_selesai - AGUSTUS $tahun_selesai";
        } else {
             // Fallback jika ada semester pendek/lainnya
             $periode_string = "PERIODE " . strtoupper($semester_text) . " $tahun_mulai/$tahun_selesai";
        }
    @endphp

    <!-- Baris 1: Judul Utama -->
    <div class="text-center text-bold fs-14" style="margin-bottom: 0;">LEMBAR PENGESAHAN</div>

    <!-- Baris 2-3: Kosong -->
    <div class="spacer"></div>
    <div class="spacer"></div>
    <div class="spacer"></div>
    <div class="spacer"></div>

    <!-- Baris 4: Sub Judul -->
    <div class="text-center text-bold fs-12">PROPOSAL KERJA PRAKTIK</div>

    <!-- Baris 5: Kosong -->
    <div class="spacer"></div>

    <!-- Baris 6: Nama Mitra -->
    <div class="text-center text-bold fs-12 text-uppercase">{{ $nama_mitra ?? 'NAMA MITRA BELUM DIISI' }}</div>

    <!-- Baris 7: Kosong -->
    <div class="spacer"></div>

    <!-- Baris 8: Periode -->
    <div class="text-center text-bold fs-12 text-uppercase">{{ $periode_string }}</div>

    <!-- Baris 9: Kosong -->
    <div class="spacer"></div>
    <div class="spacer"></div>
    <div class="spacer"></div>

    <!-- Baris 10: Logo ITK --> 
    <div class="text-center">
        <img src="{{ public_path('images/logo_itk_big.png') }}" 
             style="width: 3.21in; height: 1.77in;"  
             alt="Logo ITK">
    </div>

    <!-- Baris 10 (lanjutan space) - 12: Kosong (3 baris setelah gambar) -->
    <div class="spacer"></div>
    <div class="spacer"></div>
    <div class="spacer"></div>

    <!-- Baris 13: Disusun Oleh -->
    <div class="text-center text-bold fs-12">DISUSUN OLEH</div>

    <!-- Baris 14: Kosong -->
    <div class="spacer"></div>

    <!-- Baris 15: Nama Mahasiswa & NIM (2 Kolom Center) -->
    <table class="student-info-table" style="width: 70%; margin-left: auto; margin-right: auto;">
        <tr>
            <td style="text-align: left; width: 60%;">
                {{ $mahasiswa->user->name }}
            </td>
            <td style="text-align: right; width: 40%;">
                {{ $mahasiswa->nim }}
            </td>
        </tr>
    </table>

    <!-- Baris 16: Kosong -->
    <div class="spacer"></div>
    <div class="spacer"></div>

    <!-- Baris 17: Telah Disetujui -->
    <div class="text-center text-bold fs-12">TELAH DISETUJUI OLEH</div>

    <!-- Baris 18-19: Kosong -->
    <div class="spacer"></div>

    <!-- Baris 20-30: Tanda Tangan (2 Kolom) -->
    <table class="signature-table">
        <tr>
            <!-- KOLOM KIRI: KOORPRO -->
            <td>
                <div class="title-box">
                    <div class="fs-12">Mengetahui dan Menyetujui,</div>
                    <div class="fs-12">Koordinator Program Studi</div>
                    <div class="fs-12">Sistem Informasi</div>
                </div>
                
                <div class="signature-box">
                    @if(!empty($ttd_koorpro) && file_exists(storage_path('app/public/' . $ttd_koorpro)))
                        <img src="{{ storage_path('app/public/' . $ttd_koorpro) }}" class="signature-img" alt="TTD Koorpro">
                    @endif
                </div>
                
                <div class="fs-12 text-bold text-underline">
                    {{ $nama_koorpro }}
                </div>
                
                <div class="fs-12 text-bold">
                    NIP. {{ $nip_koorpro}}
                </div>
            </td>

            <!-- KOLOM KANAN: DOSEN PEMBIMBING -->
            <td>
                <div class="title-box">
                    <div class="fs-12">Mengetahui,</div>
                    <div class="fs-12">Dosen Pembimbing</div>
                </div>
                
                <div class="signature-box">
                    @if(!empty($ttd_dosen) && file_exists(storage_path('app/public/' . $ttd_dosen)))
                        <img src="{{ storage_path('app/public/' . $ttd_dosen) }}" class="signature-img" alt="TTD Dosen">
                    @endif
                </div>

                <div class="fs-12 text-bold text-underline">
                    {{ $nama_dosen }}
                </div>
                
                <div class="fs-12 text-bold">
                    NIP. {{ $nip_dosen }}
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
