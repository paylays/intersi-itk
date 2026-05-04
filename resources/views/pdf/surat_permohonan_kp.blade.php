@extends('pdf.layouts.base')

@section('title', 'Surat Permohonan KP')

@section('custom_styles')
    .content-body {
        text-align: justify;
        line-height: 1.5;
    }
    
    .line-height-15 {
        line-height: 1.5;
    }
    
    .table-info {
        width: 100%;
        border-collapse: collapse;
        line-height: 1.5;
    }
    
    .table-info td {
        border: none;
        vertical-align: top;
        padding: 0;
    }
    
    .td-label {
        width: 60px;
    }

    .td-colon {
        width: 15px;
        text-align: center;
    }

    .table-mahasiswa {
        width: 100%;
        border-collapse: collapse;
        margin: 0 auto;
    }
    
    .table-mahasiswa th, .table-mahasiswa td {
        border: 1px solid #000;
        padding: 5pt;
        text-align: center;
        vertical-align: middle;
    }
    
    .signature-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .signature-table td {
        border: none;
        padding: 0;
        vertical-align: top;
    }
@endsection

@section('content')
    @php
        // LOGIKA PERIODE (Sama seperti lembar permohonan KP)
        $periodeData = $kpCase->periode ?? null;
        $periode_string = "-";

        if ($periodeData) {
            $ta_parts = explode('/', $periodeData->tahun_akademik);
            $tahun_mulai = $ta_parts[0] ?? date('Y');
            $tahun_selesai = $ta_parts[1] ?? date('Y');
            
            $semester_value = $periodeData->semester instanceof \App\Enums\Semester 
                ? $periodeData->semester->value 
                : $periodeData->semester;
                
            $semester_text = strtolower($semester_value);

            if ($semester_text == 'ganjil') {
                $periode_string = "Bulan Desember $tahun_mulai s.d Februari $tahun_selesai";
            } elseif ($semester_text == 'genap') {
                $periode_string = "Bulan Juni $tahun_selesai s.d Agustus $tahun_selesai";
            } else {
                 $periode_string = "Periode " . strtoupper($semester_text) . " $tahun_mulai/$tahun_selesai";
            }
        }
    @endphp

    {{-- Baris 1: Tabel Info (Nomor Surat dkk & Tanggal) --}}
    <table class="table-info">
        <tr>
            {{-- Kolom Kiri --}}
            <td class="text-left" style="width: 60%;">
                <table style="border-collapse: collapse; width: 100%;">
                    <tr>
                        <td class="td-label">Nomor</td>
                        <td class="td-colon">:</td>
                        <td>{{ $nomor_surat }}</td>
                    </tr>
                    <tr>
                        <td class="td-label">Lampiran</td>
                        <td class="td-colon">:</td>
                        <td>1 (satu) set proposal</td>
                    </tr>
                    <tr>
                        <td class="td-label">Perihal</td>
                        <td class="td-colon">:</td>
                        <td>Permohonan Kerja Praktik</td>
                    </tr>
                </table>
            </td>
            {{-- Kolom Kanan --}}
            <td class="text-right" style="width: 40%;">
                Balikpapan, {{ $tanggal_publikasi }}
            </td>
        </tr>
    </table>

    {{-- Baris 2 & 3: Spacer --}}
    <div class="spacer"></div>
    <div class="spacer"></div>

    {{-- Baris 4 & 5: Penerima Surat --}}
    <div class="line-height-15">
        <div>Yth. Pimpinan {{ $nama_mitra }}</div>
        <div>{{ $alamat_mitra }}</div>
    </div>

    {{-- Baris 6 & 7: Spacer --}}
    <div class="spacer"></div>
    <div class="spacer"></div>

    {{-- Baris 8: Paragraf Pembuka --}}
    <div class="content-body">
        Salah satu program pendidikan pada Program Studi Sistem Informasi, Jurusan Teknik Elektro, Informatika dan Bisnis, Fakultas Sains dan Teknologi Informasi (FSTI) adalah Kerja Praktik mahasiswa. Kerja Praktik tersebut dilakukan di suatu perusahaan atau instansi tertentu sebagai latihan pengembangan diri dengan mengaplikasikan ilmu yang telah dipelajari melalui perkuliahan dan meningkatkan keterampilan mahasiswa.
    </div>

    {{-- Baris 9: Spacer --}}
    <div class="spacer"></div>

    {{-- Baris 10: Paragraf Maksud --}}
    <div class="content-body">
        Melalui surat ini, kami mengajukan permohonan untuk pelaksanaan Kerja Praktik di {{ $nama_mitra }} selama 3 bulan terhitung mulai pada {{ $periode_string }}, bagi 1 orang mahasiswa kami yang berada dalam tahap pendidikan sarjana, yaitu :
    </div>

    {{-- Baris 11: Spacer --}}
    <div class="spacer"></div>

    {{-- Baris 12: Tabel Mahasiswa --}}
    <table class="table-mahasiswa">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Program Studi</th>
                <th>Jurusan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>{{ $nama_mahasiswa }}</td>
                <td>{{ $nim_mahasiswa }}</td>
                <td>Sistem Informasi</td>
                <td>Teknik Elektro, Informatika dan Bisnis</td>
            </tr>
        </tbody>
    </table>

    {{-- Baris 13: Spacer --}}
    <div class="spacer"></div>

    {{-- Baris 14: Paragraf Narahubung --}}
    <div class="content-body">
        Selanjutnya kami memohon konfirmasi dari Bapak/Ibu atas kesediaan menerima mahasiswa kami untuk melaksanakan Kerja Praktik melalui kontak mahasiswa yang bersangkutan paling lambat 1 bulan. Adapun narahubung yang dapat dihubungi adalah Sdr. {{ $nama_mahasiswa }} (No HP {{ $nomor_telepon_mahasiswa ?? '-' }}) email <span class="text-underline">{{ $email_mahasiswa ?? '-' }}</span>.
    </div>

    {{-- Baris 15: Spacer --}}
    <div class="spacer"></div>

    {{-- Baris 16: Paragraf Penutup --}}
    <div class="content-body">
        Demikian surat permohonan ini kami sampaikan, atas kerjasama dan perhatian yang diberikan kami sampaikan terimakasih.
    </div>

    {{-- Baris 17 & 18: Spacer --}}
    <div class="spacer"></div>
    <div class="spacer"></div>

    {{-- Baris 19: Signature Box Kanan --}}
    <table class="signature-table">
        <tr>
            <td style="width: 40%;"></td> {{-- Kiri Kosong --}}
            <td class="text-left" style="width: 60%; padding-left: 20px;">
                <div style="margin-bottom: 0;">Wakil Dekan Bidang Akademik dan Kemahasiswaan</div>
                
                {{-- 4 Spacer untuk ttd --}}
                <div class="spacer"></div>
                <div class="spacer"></div>
                <div class="spacer"></div>
                <div class="spacer"></div>
                
                <div>Irma Fitria, S.Si., M.Si.</div>
                <div>NIP. 19930323202203201</div>
            </td>
        </tr>
    </table>
@endsection