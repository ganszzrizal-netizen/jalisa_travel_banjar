@extends('layouts.print')

@section('title', 'Laporan Penyewaan')

@section('content')
    <div class="header">
        <h1>{{ config('app.name') }}</h1>
        <p class="muted">Laporan Penyewaan Mobil</p>
        <p class="muted">
            Periode:
            {{ request('tanggal_dari') ? \Carbon\Carbon::parse(request('tanggal_dari'))->format('d/m/Y') : 'Awal' }}
            —
            {{ request('tanggal_sampai') ? \Carbon\Carbon::parse(request('tanggal_sampai'))->format('d/m/Y') : 'Akhir' }}
            @if (request('status'))
                · Status: {{ ucfirst(request('status')) }}
            @endif
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Mobil</th>
                <th>Lama</th>
                <th class="text-right">Biaya</th>
                <th class="text-right">Deposit</th>
                <th class="text-right">Denda</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($penyewaans as $index => $penyewaan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>#{{ str_pad($penyewaan->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $penyewaan->tanggal_sewa->format('d/m/Y') }}</td>
                    <td>{{ $penyewaan->pelanggan?->user?->name ?? '-' }}</td>
                    <td>{{ $penyewaan->mobil?->plat_nomor }} — {{ $penyewaan->mobil?->merk }} {{ $penyewaan->mobil?->model }}</td>
                    <td>{{ $penyewaan->lama_sewa }} hari</td>
                    <td class="text-right">Rp {{ number_format((float) $penyewaan->total_biaya, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format((float) $penyewaan->deposit, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format((float) ($penyewaan->pengembalian?->denda ?? 0), 0, ',', '.') }}</td>
                    <td>{{ ucfirst($penyewaan->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align:center">Tidak ada data.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="6" class="text-right">Total</td>
                <td class="text-right">Rp {{ number_format((float) $totalBiaya, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format((float) $totalDeposit, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format((float) $totalDenda, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <p class="muted" style="margin-top:24px;text-align:right">
        Dicetak: {{ now()->format('d/m/Y H:i') }}
    </p>
@endsection
