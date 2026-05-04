@extends('pdf.layouts.base')

@section('title', 'Form KP-003')

@section('custom_styles')
    .content-body {
        text-align: justify;
        line-height: 1.5;
    }
    
    .table-data {
        width: 100%;
        border-collapse: collapse;
    }
    
    .table-data td {
        vertical-align: top;
    }

    .data-label {
        width: 1.5in;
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

    .table-penilaian {
        width: 100%;
        border-collapse: collapse;
        margin: 0 auto;
    }
    
    .table-penilaian th, .table-penilaian td {
        border: 1px solid #000;
        padding: 5pt;
        text-align: center;
        vertical-align: middle;
    }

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
        width: 40%;
        padding-left: 0.1in;
    }

    .signature-box {
        height: 1cm;
    }

    .signature-img {
        max-height: 2cm;
        max-width: 80%;
        object-fit: contain;
    }

    .sig-title {
        height: 3.5em;
        font-size: 12pt;
        margin-bottom: 0;
        display: block;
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
        // $periode dikirim langsung sebagai Eloquent object dari FormKp003PdfService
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

    <div class="text-right" style="margin-bottom: 12pt;">
        <span class="text-bold">Form. KP-003</span>
    </div>

    <div class="spacer"></div>

    <div class="text-center text-bold" style="margin-bottom: 0; height: 12pt;">
        FORM PENILAIAN PEMBIMBING LAPANGAN*)
    </div>

    <div class="spacer"></div>
    <div class="spacer"></div>

    <table class="table-data">
        <tr>
            <td class="data-label">Mahasiswa / NIM</td>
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
            <td class="data-label">Perguruan Tinggi</td>
            <td class="data-colon">:</td>
            <td class="data-value">Institut Teknologi Kalimantan</td>
        </tr>
        <tr>
            <td class="data-label">Mitra KP</td>
            <td class="data-colon">:</td>
            <td class="data-value">{{ $mitra_kp }}</td>
        </tr>
        <tr>
            <td class="data-label">Periode KP</td>
            <td class="data-colon">:</td>
            <td class="data-value">{{ $periode_string }}</td>
        </tr>
    </table>

    <div class="spacer"></div>

    <table class="table-penilaian">
        <thead>
            <tr>
                <th>NO</th>
                <th>ASPEK PENILAIAN</th>
                <th>PERSENTASE</th>
                <th>ANGKA</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td style="text-align: left;">
                    Laporan KP <br>
                    a. Proses Pelaksanaan KP <br>
                    b. Isi Laporan KP <br>
                    c. Kepenulisan KP
                </td>
                <td>30%</td>
                <td></td>
            </tr>
            <tr>
                <td>2</td>
                <td style="text-align: left;">
                    Kinerja <br>
                    a. Kerjasama <br>
                    b. Disiplin <br>
                    c. Berpikir Kritis <br>
                    d. Skill <br>
                    e. Kontribusi
                </td>
                <td>70%</td>
                <td></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center; font-weight: bold;">TOTAL</td>
                <td style="font-weight: bold;">100%</td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <div class="spacer"></div>

    <table class="signature-table">
        <tr>
            <td class="sig-col-left" style="border-right: 1px solid #fff;">
                <div class="spacer"></div>
                <div class="spacer"></div>
                <div class="spacer"></div>

                <div style="margin-bottom: 0; height: 12pt;">
                    <span>Mengetahui,</span>
                </div>
                <div class="sig-title">Atasan Pembimbing Lapangan</div>

                <div class="signature-box"></div>

                <div class="sig-name">(.........................................)</div>
                <div class="sig-nip"></div>
            </td>

            <td class="sig-col-right" style="border-left: 1px solid #fff;">
                <div style="margin-bottom: 0; height: 12pt;">
                    <span>Balikpapan, {{ $tanggal_publikasi }}</span>
                </div>

                <div class="spacer"></div>
                <div class="spacer"></div>
                <div class="spacer"></div>

                <div class="sig-title">Pembimbing Lapangan</div>

                <div class="signature-box"></div>

                <div class="sig-name">({{ $nama_pembimbing_lapangan }})</div>
                @if($nip_pembimbing_lapangan && $nip_pembimbing_lapangan !== '-')
                <div class="sig-nip">NIP/NIPH. {{ $nip_pembimbing_lapangan }}</div>
                @endif
            </td>
        </tr>
    </table>

    <div class="spacer"></div>

    <div class="fs-10 text-left">
        Skala penilaian (0 – 100).
        <br>
        *) Formulir Individu
    </div>
@endsection
