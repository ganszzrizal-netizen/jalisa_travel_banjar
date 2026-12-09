@extends('layouts.print')

@section('title', 'Surat Perjanjian Sewa')

@section('content')
    <div class="header">
        <h1>{{ config('app.name') }}</h1>
        <p class="muted">Surat Perjanjian Sewa Kendaraan</p>
        <p class="muted">Nomor: SP/{{ str_pad($penyewaan->id, 4, '0', STR_PAD_LEFT) }}/{{ $penyewaan->tanggal_sewa->format('Y') }}</p>
    </div>

    <p>Pada hari ini, {{ $penyewaan->tanggal_sewa->translatedFormat('l, d F Y') }}, telah dibuat perjanjian sewa kendaraan antara:</p>

    <h2>Pihak Pertama (Penyedia)</h2>
    <div class="grid">
        <div><span class="label">Nama Perusahaan:</span> {{ config('app.name') }}</div>
        <div><span class="label">Petugas:</span> {{ $penyewaan->petugas?->name ?? '-' }}</div>
    </div>

    <h2>Pihak Kedua (Penyewa)</h2>
    <div class="grid">
        <div><span class="label">Nama:</span> {{ $penyewaan->pelanggan?->user?->name ?? '-' }}</div>
        <div><span class="label">NIK:</span> {{ $penyewaan->pelanggan?->nik ?? '-' }}</div>
        <div><span class="label">No. SIM:</span> {{ $penyewaan->pelanggan?->no_sim ?? '-' }}</div>
        <div><span class="label">Telepon:</span> {{ $penyewaan->pelanggan?->telepon ?? '-' }}</div>
        <div style="grid-column:1 / -1"><span class="label">Alamat:</span> {{ $penyewaan->pelanggan?->alamat ?? '-' }}</div>
    </div>

    <h2>Data Kendaraan</h2>
    <table>
        <tbody>
            <tr><th style="width:30%">Merk / Model</th><td>{{ $penyewaan->mobil?->merk }} {{ $penyewaan->mobil?->model }}</td></tr>
            <tr><th>Plat Nomor</th><td>{{ $penyewaan->mobil?->plat_nomor }}</td></tr>
            <tr><th>Jenis</th><td>{{ $penyewaan->mobil?->jenisMobil?->nama_jenis ?? '-' }}</td></tr>
            <tr><th>Tahun</th><td>{{ $penyewaan->mobil?->tahun }}</td></tr>
            <tr><th>Tarif per Hari</th><td>Rp {{ number_format((float) $penyewaan->mobil?->tarif_per_hari, 0, ',', '.') }}</td></tr>
        </tbody>
    </table>

    <h2>Ketentuan Sewa</h2>
    <table>
        <tbody>
            <tr><th style="width:30%">Tanggal Sewa</th><td>{{ $penyewaan->tanggal_sewa->format('d/m/Y') }}</td></tr>
            <tr><th>Lama Sewa</th><td>{{ $penyewaan->lama_sewa }} hari</td></tr>
            <tr><th>Rencana Kembali</th><td>{{ \Carbon\Carbon::parse($penyewaan->tanggal_rencana_kembali)->format('d/m/Y') }}</td></tr>
            <tr><th>Biaya Sewa</th><td>Rp {{ number_format((float) $penyewaan->total_biaya, 0, ',', '.') }}</td></tr>
            <tr><th>Deposit</th><td>Rp {{ number_format((float) $penyewaan->deposit, 0, ',', '.') }}</td></tr>
            <tr><th>Total Dibayar</th><td>Rp {{ number_format((float) $penyewaan->total_biaya + (float) $penyewaan->deposit, 0, ',', '.') }}</td></tr>
        </tbody>
    </table>

    <p style="margin-top:16px">
        Keterlambatan pengembalian dikenakan denda sebesar 50% dari tarif per hari untuk setiap hari keterlambatan.
        Penyewa wajib menjaga kendaraan dan bertanggung jawab atas segala kerusakan selama masa sewa.
    </p>

    <table style="margin-top:40px;border:none">
        <tr>
            <td style="border:none;text-align:center;width:50%">
                Pihak Pertama<br><br><br><br>
                ({{ $penyewaan->petugas?->name ?? '....................' }})
            </td>
            <td style="border:none;text-align:center;width:50%">
                Pihak Kedua<br><br><br><br>
                ({{ $penyewaan->pelanggan?->user?->name ?? '....................' }})
            </td>
        </tr>
    </table>
@endsection
