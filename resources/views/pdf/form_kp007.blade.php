@extends('pdf.layouts.base')

@section('title', 'Form KP-007')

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

    .table-pengumpulan {
        width: 100%;
        border-collapse: collapse;
        margin: 0 auto;
    }
    
    .table-pengumpulan th, .table-pengumpulan td {
        border: 1px solid #000;
        padding: 3pt;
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
        width: 25%;
        padding-left: 0.1in;
    }

    .signature-box {
        height: 2cm;
    }

    .signature-img {
        max-height: 3cm;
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
    <div class="text-right" style="margin-bottom: 12pt;">
        <span class="text-bold">Form. KP-007</span>
    </div>

    <div class="spacer"></div>

    <div class="text-center text-bold">
        FORM BUKTI TANDA TERIMA PENGUMPULAN
    </div>
    <div class="text-center text-bold">
        LAPORAN KERJA PRAKTIK
    </div>

    <div class="spacer"></div>

    <table class="table-data">
        <tr>
            <td class="data-label text-bold">Mahasiswa / NIM</td>
            <td class="data-colon">:</td>
            <td class="data-value">{{ $nama_mahasiswa }} / {{ $nim_mahasiswa }}</td>
        </tr>
        <tr>
            <td class="data-label text-bold">Program Studi</td>
            <td class="data-colon">:</td>
            <td class="data-value">Sistem Informasi</td>
        </tr>
        <tr>
            <td class="data-label text-bold">Jurusan</td>
            <td class="data-colon">:</td>
            <td class="data-value">Teknik Elektro, Informatika dan Bisnis</td>
        </tr>
        <tr>
            <td class="data-label text-bold">Fakultas</td>
            <td class="data-colon">:</td>
            <td class="data-value">Sains dan Teknologi Informasi</td>
        </tr>
    </table>

    <div class="spacer"></div>

    <table class="table-pengumpulan">
        <thead>
            <tr>
                <th style="width: 10px;">NO</th>
                <th colspan="2">Unit Penerima</th>
                <th>Tanggal Penerimaan</th>
                <th>Nama Penerima</th>
                <th>Tanda Tangan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td style="text-align: left; width: 30px;">Perpustakaan ITK</td>
                <td style="text-align: left;">
                    1 Laporan <br>
                    <span style="font-style: italic;">(Hard Copy)</span>
                </td>
                <td></td>
                <td></td>
                <td style="width: 20px;"></td>
            </tr>
            <tr>
                <td>2</td>
                <td style="text-align: left; width: 30px;">Fakultas</td>
                <td style="text-align: left;">
                    1 Laporan <br>
                    <span style="font-style: italic;">(Hard Copy)</span><br>
                    1 Poster <br>
                    <span style="font-style: italic;">(Soft Copy)</span>
                </td>
                <td style="width: 30px;"></td>
                <td></td>
                <td style="width: 20px;"></td>
            </tr>
            <tr>
                <td>3</td>
                <td style="text-align: left; width: 30px;">Mitra KP (jika dibutuhkan)</td>
                <td style="text-align: left;">
                    1 Laporan <br>
                    <span style="font-style: italic;">(Hard Copy)</span>
                </td>
                <td style="width: 30px;"></td>
                <td></td>
                <td style="width: 20px;"></td>
            </tr>
        </tbody>
    </table>
@endsection