<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Pendaftaran KP</title>
    <style>
        /* ATUR UKURAN KERTAS DAN MARGIN DI SINI */
        @page {
            size: A4 portrait;
            margin: 2.5cm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }

        /* HEADER JUDUL */
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .header h1 {
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 5px 0;
            text-transform: uppercase;
        }

        .header p {
            font-size: 11px;
            margin: 0;
        }

        /* LAYOUT INFO MENGGUNAKAN TABLE (LEBIH RAPI DI PDF) */
        .info-table {
            width: 100%;
            margin-bottom: 20px;
            border: none;
        }
        
        .info-table td {
            border: none;
            padding: 3px 0;
            vertical-align: top;
            font-size: 11px;
        }

        /* TABEL DATA UTAMA */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .data-table thead th {
            background-color: #4472C4;
            color: #fff;
            font-weight: bold;
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            font-size: 10px;
            vertical-align: middle;
        }

        .data-table tbody td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 10px;
            vertical-align: top;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        /* UTILITIES */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }
        .badge { font-weight: bold; }
        .badge-success { color: green; }
        .badge-danger { color: red; }
        .badge-warning { color: orange; }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            font-size: 9px;
            text-align: right;
            border-top: 1px solid #ccc;
            padding-top: 5px;
            font-style: italic;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <h1>LAPORAN PENDAFTARAN KERJA PRAKTIK (KP)</h1>
        <p>Program Studi Sistem Informasi</p>
    </div>

    <!-- INFORMASI RINGKASAN (Menggunakan Table agar Rapi) -->
    <table class="info-table">
        <tr>
            <td width="15%"><strong>Periode</strong></td>
            <td width="2%">:</td>
            <td width="43%">{{ $periode->nama_periode ?? 'Semua Periode' }}</td>
            
            <td width="20%"><strong>Total Pendaftaran</strong></td>
            <td width="2%">:</td>
            <td width="18%">{{ $data->count() }} Mahasiswa</td>
        </tr>
        <tr>
            <td><strong>Tanggal Cetak</strong></td>
            <td>:</td>
            <td>{{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y HH:mm') }}</td>

            <td><strong>Diterima</strong></td>
            <td>:</td>
            <td>{{ $data->where('status', 'DITERIMA')->count() }}</td>
        </tr>
        <tr>
            <td><strong>Dicetak Oleh</strong></td>
            <td>:</td>
            <td>{{ auth()->user()->name }}</td>

            <td><strong>Menunggu/Ditolak</strong></td>
            <td>:</td>
            <td>
                {{ $data->where('status', 'PENDING')->count() }} / 
                {{ $data->where('status', 'DITOLAK')->count() }}
            </td>
        </tr>
    </table>

    <!-- TABEL DATA -->
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">NIM</th>
                <th width="20%">Nama Mahasiswa</th>
                <th width="20%">Nama Mitra</th>
                <th width="20%">Bidang KP</th>
                <th width="8%">SKS</th>
                <th width="15%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $item->mahasiswa->nim ?? '-' }}</td>
                    <td>
                        {{ $item->mahasiswa->user->name ?? '-' }}<br>
                        <small style="color: #666;">{{ $item->mahasiswa->prodi ?? 'Sistem Informasi' }}</small>
                    </td>
                    <td>
                        {{ $item->mitra_awal }}<br>
                        <small style="font-size: 8px; color: #555;">{{ Str::limit($item->alamat_mitra, 50) }}</small>
                    </td>
                    <td>{{ $item->jenis_bidang }}</td>
                    <td class="text-center">{{ $item->sks_lulus }}</td>
                    <td class="text-center">
                        @if ($item->status === 'DITERIMA')
                            <span class="badge badge-success">DITERIMA</span>
                        @elseif ($item->status === 'DITOLAK')
                            <span class="badge badge-danger">DITOLAK</span>
                        @else
                            <span class="badge badge-warning">PENDING</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 20px;">
                        <em>Tidak ada data pendaftaran untuk periode ini.</em>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        Dicetak melalui Sistem Informasi Manajemen KP
    </div>

</body>
</html>
