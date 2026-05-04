@extends('pdf.layouts.base')

@section('title', 'Form KP-004')

@section('custom_styles')
    /* Form Data Fields */
    .form-row {
        display: flex;
        margin-bottom: 0;
        height: 12pt;
    }

    .table-data {
        width: 100%;
        border-collapse: collapse;
    }

    .table-data td {
        vertical-align: top;
    }

    .data-label {
        width: 2in;
        text-align: left;
        padding-right: 0.1in;
    }

    .data-colon {
        width: 10px;
        text-align: center;
    }

    .data-value {
        text-align: left;
        padding-left: 0.1in;
    }

    .table-checklist {
        width: 100%;
        border-collapse: collapse;
        margin: 0 auto;
        line-height: 1.5;
    }
    
    .table-checklist td {
        border: 1px solid #000;
        padding: 5pt;
        text-align: center;
        vertical-align: middle;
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
        height: 2cm;
        display: flex;
        align-items: flex-end;
        justify-content: flex-start;
        width: 100%;
        margin-top: 10pt;
        margin-bottom: 10pt;
    }

    .signature-img {
        max-height: 2cm;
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
        $periodeData = $periode ?? null;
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
                $periode_string = "Bulan Desember $tahun_mulai - Februari $tahun_selesai";
            } elseif ($semester_text == 'genap') {
                $periode_string = "Bulan Juni $tahun_selesai - Agustus $tahun_selesai";
            } else {
                $periode_string = "Periode " . strtoupper($semester_text) . " $tahun_mulai/$tahun_selesai";
            }
        }
    @endphp

    {{-- Form Identifier --}}
    <div class="text-right" style="margin-bottom: 12pt;">
        <span class="text-bold">Form. KP-004</span>
    </div>

    <div class="spacer"></div>

    {{-- Form Title --}}
    <div class="text-center text-bold" style="margin-bottom: 0; height: 12pt;">
        FORMULIR PENDAFTARAN SEMINAR HASIL KERJA PRAKTIK
    </div>

    <div class="spacer"></div>
    <div class="spacer"></div>

    {{-- Form Data --}}
    <table class="table-data">
        <tr>
            <td class="data-label">Nama Mahasiswa / NIM</td>
            <td class="data-colon">:</td>
            <td class="data-value">{{ $nama_mahasiswa }} / {{ $nim_mahasiswa }}</td>
        </tr>
        <tr>
            <td class="data-label">Program Studi</td>
            <td class="data-colon">:</td>
            <td class="data-value">Sistem Informasi</td>
        </tr>
        <tr>
            <td class="data-label">Jurusan</td>
            <td class="data-colon">:</td>
            <td class="data-value">Teknik Elektro, Informatika dan Bisnis</td>
        </tr>
        <tr>
            <td class="data-label">Fakultas</td>
            <td class="data-colon">:</td>
            <td class="data-value">Sains dan Teknologi Informasi</td>
        </tr>
        <tr>
            <td class="data-label">Mitra KP</td>
            <td class="data-colon">:</td>
        </tr>
        <tr>
            <td class="data-label" style="padding-left: 30px;">Nama</td>
            <td class="data-colon">:</td>
            <td class="data-value">{{ $mitra_kp }}</td>
        </tr>
        <tr>
            <td class="data-label" style="padding-left: 30px;">Alamat</td>
            <td class="data-colon">:</td>
            <td class="data-value">{{ $alamat_mitra }}</td>
        </tr>
        <tr>
            <td class="data-label">Periode KP</td>
            <td class="data-colon">:</td>
            <td class="data-value">{{ $periode_string }}</td>
        </tr>
    </table>

    <div class="spacer"></div>

    <div class="text-left">
        <span style="font-style: italic;">Checklist</span> Kelengkapan Pendaftaran:
    </div>
    
    <table class="table-checklist">
        <tbody>
            <tr>
                <td style="border-right-color: transparent; vertical-align: top;">1.</td>
                <td style="text-align: left;">
                    Laporan KP yang sudah disetujui oleh Dosen Pembimbing dan <br>
                    Pembimbing Lapangan yang dilengkapi dengan lampiran <br>
                    a. <span style="font-style: italic;">Log sheet</span> Mingguan <span class="text-bold">(Form. KP-002)</span> <br>
                    b. <span style="color: red;">Surat Keterangan Selesai KP dari Mitra KP </span> <br>
                    c. <span style="color: red;">Surat Pernyataan Orisinalitas</span>
                </td>
                <td style="width: 50px;"></td>
            </tr>
            <tr>
                <td style="border-right-color: transparent; vertical-align: top;">2.</td>
                <td style="text-align: left;">Lembar Penilaian dari Pembimbing Lapangan <span class="text-bold">(Form. KP-003)</span></td>
                <td style="width: 50px;"></td>
            </tr>
            <tr>
                <td style="border-right-color: transparent; vertical-align: top;">3.</td>
                <td style="text-align: left; color: red;">Surat Pernyataan Persetujuan Publikasi Laporan Kerja Praktik Mitra KP</td>
                <td style="width: 50px;"></td>
            </tr>
        </tbody>
    </table>

    <div class="spacer"></div>
    <div class="spacer"></div>

    {{-- Signature Section --}}
    <table class="signature-table">
        <tr>
            {{-- Left Column: Dosen Pembimbing --}}
            <td class="sig-col-left" style="border-right: 1px solid #fff;">
                <div class="spacer"></div>
                <div class="spacer"></div>

                <div class="sig-title">Dosen Pembimbing KP,</div>

                <div class="signature-box">
                    <img src="{{ storage_path('app/public/' . $ttd_dosen) }}" class="signature-img">
                </div>

                <div class="sig-name">({{ $nama_dosen }})</div>
                <div class="sig-nip">NIP. {{ $nip_dosen }}</div>
            </td>

            {{-- Right Column: Mahasiswa & Tanggal --}}
            <td class="sig-col-right" style="border-left: 1px solid #fff;">
                <div style="margin-bottom: 0; height: 12pt;">
                    <span>Balikpapan, {{ $tanggal_publikasi }}</span>
                </div>

                <div class="spacer"></div>

                <div class="sig-title">Mahasiswa,</div>

                <div class="signature-box">
                    <img src="{{ storage_path('app/public/' . $ttd_mahasiswa) }}" class="signature-img">
                </div>

                <div class="sig-name">({{ $nama_mahasiswa }})</div>
                <div class="sig-nip">NIM. {{ $nim_mahasiswa }}</div>
            </td>
        </tr>
    </table>
@endsection
