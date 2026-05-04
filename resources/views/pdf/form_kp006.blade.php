@extends('pdf.layouts.base')

@section('title', 'Form KP-006')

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
        <span class="text-bold">Form. KP-006</span>
    </div>

    <div class="spacer"></div>

    <div class="text-center text-bold" style="margin-bottom: 0; height: 12pt;">
        BERITA ACARA PELAPORAN HASIL KERJA PRAKTIK
    </div>

    <div class="spacer"></div>

    <div class="content-body">
        Pada hari {{ $hari_pelaksanaan_semhas }}, tanggal {{ $tanggal_pelaksanaan_semhas }}, pada pukul 09.00 s/d 15.00 WITA, telah dilaksananakan Seminar Hasil KP di Kampus Institut Teknologi Kalimantan atas nama :
    </div>

    <div class="spacer"></div>
    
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
            <td class="data-value">{{ $mitra_kp }}</td>
        </tr>
        <tr>
            <td class="data-label">Periode KP</td>
            <td class="data-colon">:</td>
            <td class="data-value">{{ $periode_string }}</td>
        </tr>
        <tr>
            <td class="data-label">Judul Tugas Khusus</td>
            <td class="data-colon">:</td>
            <td class="data-value">{{ $judul_kp }}</td>
        </tr>
        <tr>
            <td class="data-label">Dosen Pembimbing</td>
            <td class="data-colon">:</td>
            <td class="data-value">{{ $nama_dosen }}</td>
        </tr>
        <tr>
            <td class="data-label">Pembimbing Lapangan</td>
            <td class="data-colon">:</td>
            <td class="data-value">{{ $nama_pembimbing_lapangan }}</td>
        </tr>
    </table>

    <div class="spacer"></div>

    <div class="content-body">
        Berdasarkan hasil Keputusan Tim Penguji Seminar Hasil KP. Mahasiswa tersebut dinyatakan:
    </div>

    <div style="margin-top: 8pt; margin-bottom: 10pt;">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td class="text-bold" style="width: 20%; text-align: left;">
                    <span style="display: inline-block; width: 13pt; height: 13pt; line-height: 13pt; text-align: center; border: 1px solid #000; margin-right: 5pt; vertical-align: middle;">
                        {!! $is_lulus_kp ? 'V' : '&nbsp;' !!}
                    </span>
                    LULUS
                </td>
                <td class="text-bold" style="width: 80%; text-align: left;">
                    <span style="display: inline-block; width: 13pt; height: 13pt; line-height: 13pt; text-align: center; border: 1px solid #000; margin-right: 5pt; vertical-align: middle;">
                       {!! $is_tidak_lulus_kp ? 'V' : '&nbsp;' !!}
                    </span>
                    TIDAK LULUS
                </td>
            </tr>
        </table>
    </div>

    <table class="table-penilaian">
        <thead>
            <tr>
                <th>NO</th>
                <th>TIM PENGUJI</th>
                <th>NILAI</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1.</td>
                <td style="text-align: left;">
                    DOSEN PEMBIMBING <span class="text-bold">(Form. KP-005)</span>
                </td>
                <td>{{ $nilai_akhir_dosen }}</td>
            </tr>
            <tr>
                <td>2.</td>
                <td style="text-align: left;">
                    PEMBIMBING LAPANGAN <span class="text-bold">(Form. KP-003)</span>
                </td>
                <td>{{ $nilai_akhir_pembimbing_lapangan }}</td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center; font-weight: bold;">TOTAL</td>
                <td style="font-weight: bold;">{{ $total_nilai }}</td>
            </tr>
        </tbody>
    </table>
    <div class="text-left">Dengan Nilai Akhir {{ $total_nilai }}</div>
    <div class="text-left">Demikian berita acara ini dibuat dengan sebenarnya.</div>

    <div class="spacer"></div>
    <div class="spacer"></div>
    <div class="spacer"></div>

    <table class="signature-table">
        <tr>
            <td class="sig-col-left" style="border-left: 1px solid #fff; width: 50%;">
                <div class="spacer"></div>

                <div class="text-left text-bold" style="margin-bottom: 0; height: 12pt;">
                    CATATAN                    
                </div>
                <div class="text-left text-bold" style="margin-bottom: 0; height: 12pt;">
                    Persentase Nilai Akhir KP:                    
                </div>
                <div class="text-left" style="margin-bottom: 0; height: 12pt;">
                    Dosen Pembimbing 40% 
                </div>
                <div class="text-left" style="margin-bottom: 0; height: 12pt;">
                    Pembimbing Lapangan 60% 
                </div>
            </td>
            <td class="sig-col-right" style="border-right: 1px solid #fff; width: 50%;">
                <div style="margin-bottom: 0; height: 12pt;">
                    <span>Balikpapan, {{ $tanggal_publikasi }}</span>
                </div>
                
                <div class="sig-title">Dosen Pembimbing,</div>

                <div class="signature-box">
                    <img src="{{ storage_path('app/public/' . $ttd_dosen) }}" class="signature-img">
                </div>

                <div class="sig-name">({{ $nama_dosen }})</div>
                <div class="sig-nip">NIP. {{ $nip_dosen }}</div>
            </td>
        </tr>
    </table>
@endsection
