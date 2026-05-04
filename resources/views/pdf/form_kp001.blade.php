@extends('pdf.layouts.base')

@section('title', 'Form KP-001')

@section('custom_styles')
    /* Form Data Fields */
    .form-row {
        display: flex; 
        margin-bottom: 0;
        height: 12pt;
    }
    
    .form-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .form-table td {
        vertical-align: top;
        padding-bottom: 5pt;
    }

    .form-label {
        width: 2in;
        text-align: left;
        padding-right: 0.1in;
    }

    .form-colon {
        width: 10px;
        text-align: center;
    }

    .form-value {
        text-align: left;
        padding-left: 0.1in;
    }

    /* Signature Table */
    .signature-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 12pt;
    }

    .signature-table td {
        vertical-align: top;
        text-align: left;
        padding: 0;
    }

    .sig-col-left {
        width: 50%;
        padding-right: 0.1in;
    }

    .sig-col-right {
        width: 25%;
        padding-left: 0.1in;
    }

    .signature-box {
        height: 3cm;
        display: flex;
        align-items: flex-end;
        justify-content: flex-start;
        width: 100%;
        margin-top: 10pt;
        margin-bottom: 10pt;
    }

    .signature-img {
        max-height: 3cm;
        max-width: 80%;
        object-fit: contain;
    }

    .sig-title {
        font-size: 12pt;
        margin-bottom: 0;
    }

    .sig-name {
        font-size: 12pt;
        margin: 0;
    }

    .sig-nip {
        font-size: 12pt;
        margin: 0;
    }
@endsection

@section('content')
    @php
        // LOGIKA PERIODE
        // Asumsi format $periode->tahun_akademik adalah "2025/2026"
        $periodeData = $pendaftaran->kpCase->periode ?? null;
        $periode_string = "-";

        if ($periodeData) {
            $ta_parts = explode('/', $periodeData->tahun_akademik);
            $tahun_mulai = $ta_parts[0] ?? date('Y');
            $tahun_selesai = $ta_parts[1] ?? date('Y');
            
            // PERBAIKAN DI SINI: Akses properti ->value karena ini Enum
            // Kita cek dulu apakah dia object Enum atau string biasa (untuk jaga-jaga)
            $semester_value = $periodeData->semester instanceof \App\Enums\Semester 
                ? $periodeData->semester->value 
                : $periodeData->semester;
                
            $semester_text = strtolower($semester_value);

            if ($semester_text == 'ganjil') {
                // Rule 1: DESEMBER TAHUN_AWAL - FEBRUARI TAHUN_AKHIR
                $periode_string = "Bulan Desember $tahun_mulai - Februari $tahun_selesai";
            } elseif ($semester_text == 'genap') {
                // Rule 2: JUNI TAHUN_AKHIR - FEBRUARI TAHUN_AKHIR (Sesuai request awal Anda "Februari 2026")
                // Jika mau ubah ke Agustus, ganti 'FEBRUARI' jadi 'AGUSTUS'
                $periode_string = "Bulan Juni $tahun_selesai - Agustus $tahun_selesai";
            } else {
                 // Fallback jika ada semester pendek/lainnya
                 $periode_string = "Periode " . strtoupper($semester_text) . " $tahun_mulai/$tahun_selesai";
            }
        }
    @endphp

    {{-- Row 8: Form KP-001 --}}
    <div class="text-right" style="margin-bottom: 12pt;">
        <span class="text-bold">Form. KP-001</span>
    </div>

    {{-- Row 9: Empty --}}
    <div class="spacer"></div>

    {{-- Row 10: Form Title --}}
    <div class="text-center text-bold" style="margin-bottom: 0; height: 12pt;">
        FORMULIR PENDAFTARAN KERJA PRAKTIK
    </div>

    {{-- Row 11-12: Empty --}}
    <div class="spacer"></div>
    <div class="spacer"></div>

    {{-- Form Data using Table for better layout in PDF --}}
    <table class="form-table">
        <tr>
            <td class="form-label">Nama Mahasiswa</td>
            <td class="form-colon">:</td>
            <td class="form-value">{{ $nama_mahasiswa }}</td>
        </tr>
        <tr>
            <td class="form-label">NIM</td>
            <td class="form-colon">:</td>
            <td class="form-value">{{ $nim_mahasiswa }}</td>
        </tr>
        <tr>
            <td class="form-label">Program Studi</td>
            <td class="form-colon">:</td>
            <td class="form-value">Sistem Informasi</td>
        </tr>
        <tr>
            <td class="form-label">Jurusan</td>
            <td class="form-colon">:</td>
            <td class="form-value">Teknik Elektro, Informatika dan Bisnis</td>
        </tr>
        <tr>
            <td class="form-label">Fakultas</td>
            <td class="form-colon">:</td>
            <td class="form-value">Sains dan Teknologi Informasi</td>
        </tr>
        <tr>
            <td class="form-label">Mitra KP</td>
            <td class="form-colon">:</td>
            {{-- Menggunakan $mitra_kp yang sudah disiapkan di LembarPermohonanKpService --}}
            <td class="form-value">{{ $mitra_kp }}</td>
        </tr>
        <tr>
            <td class="form-label">Alamat Mitra</td>
            <td class="form-colon">:</td>
            {{-- Menggunakan $alamat_mitra dari service (mendukung override saat ganti mitra) --}}
            <td class="form-value">{{ $alamat_mitra }}</td>
        </tr>
        <tr>
            <td class="form-label">Jenis/Bidang</td>
            <td class="form-colon">:</td>
            <td class="form-value">{{ $jenis_bidang }}</td>
        </tr>
        <tr>
            <td class="form-label">Periode KP</td>
            <td class="form-colon">:</td>
            <td class="form-value">{{ $periode_string }}</td>
        </tr>
    </table>

    {{-- Spacer before Signature Section --}}
    <div class="spacer"></div>
    <div class="spacer"></div>
    <div class="spacer"></div>
    <div class="spacer"></div>

    {{-- Signature Section (2 Columns) including Date --}}
    <table class="signature-table">
        <tr>
            {{-- Left Column: Dosen Pembimbing --}}
            <td class="sig-col-left" style="border-right: 1px solid #fff;">
                {{-- To align vertically with Date + 2 Spacers, add equivalent spacing here --}}
                <div style="height: 12pt;"></div> <!-- Balikpapan equivalent -->
                <div class="spacer"></div> <!-- Spacer 1 equivalent -->
                <div class="spacer"></div> <!-- Spacer 2 equivalent -->
                
                {{-- Row 29: Title --}}
                <div class="sig-title">Dosen Pembimbing KP,</div>

                {{-- Row 30-34: Signature Box --}}
                <div class="signature-box">
                    @if(!empty($ttd_dosen) && file_exists(storage_path('app/public/' . $ttd_dosen)))
                        <img src="{{ storage_path('app/public/' . $ttd_dosen) }}" class="signature-img" alt="TTD Dosen">
                    @else
                        <br><br><br> <!-- Space placeholder if no signature -->
                    @endif
                </div>

                {{-- Row 35: Nama Dosen --}}
                <div class="sig-name">({{ $nama_dosen }})</div>

                {{-- Row 36: NIP Dosen --}}
                <div class="sig-nip">NIP. {{ $nip_dosen }}</div>
            </td>

            {{-- Right Column: Mahasiswa & Tanggal --}}
            <td class="sig-col-right" style="border-left: 1px solid #fff;">
                {{-- Row 26: Tanggal Download --}}
                <div style="margin-bottom: 0; height: 12pt;">
                    <span>Balikpapan, {{ $tanggal_publikasi }}</span>
                </div>
            
                <div class="spacer"></div>
                <div class="spacer"></div>

                {{-- Row 29: Title --}}
                <div class="sig-title">Mahasiswa,</div>

                {{-- Row 30-34: Signature Box --}}
                <div class="signature-box">
                    @if(!empty($ttd_mahasiswa) && file_exists(storage_path('app/public/' . $ttd_mahasiswa)))
                        <img src="{{ storage_path('app/public/' . $ttd_mahasiswa) }}" class="signature-img" alt="TTD Mahasiswa">
                    @else
                        <br><br><br> <!-- Space placeholder if no signature -->
                    @endif
                </div>

                {{-- Row 35: Nama Mahasiswa --}}
                <div class="sig-name">({{ $nama_mahasiswa }})</div>

                {{-- Row 36: NIM Mahasiswa --}}
                <div class="sig-nip">NIM. {{ $nim_mahasiswa }}</div>
            </td>
        </tr>
    </table>
@endsection