@extends('layouts.master')

@section('title', 'Laporan Peminjaman')

@section('dashboard', 'text-dark')
@section('equipment_category', 'text-dark')
@section('equipment_location', 'text-dark')
@section('equipment', 'text-dark')
@section('loans', 'text-dark')
@section('repots', 'active bg-gradient-dark text-white')
@section('settings', 'text-dark')
@section('user', 'text-dark')

@section('content')
    <div class="card my-4">
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
            <div
                class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center px-3">
                <h6 class="text-white text-capitalize">Laporan Peminjaman</h6>
                <form action="{{ route('admin.reports.print') }}" method="GET" target="_blank">
                    @if (request('month'))
                        <input type="hidden" name="month" value="{{ request('month') }}">
                        <button class="btn btn-sm btn-light text-dark">Cetak PDF</button>
                    @endif
                </form>
            </div>
        </div>

        <div class="card-body px-4 pb-4">
            <form method="GET" action="{{ route('admin.reports.index') }}" class="mb-4">
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label">Pilih Bulan</label>
                        <input type="month" name="month" class="form-control border border-light px-3 py-2"
                            value="{{ request('month') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">.</label> <br>
                        <button type="submit" class="btn btn-dark">Tampilkan</button>
                    </div>
                </div>
            </form>

            @if ($transactions && count($transactions))
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr class="bg-dark ">
                                <th class="text-white" style="font-size: 14px">No</th>
                                <th class="text-white" style="font-size: 14px">Nama Peminjam</th>
                                <th class="text-white" style="font-size: 14px">Barang yang Peminjam</th>
                                <th class="text-white" style="font-size: 14px">Tanggal Pinjam</th>
                                <th class="text-white" style="font-size: 14px">Tanggal Kembali</th>
                                <th class="text-white" style="font-size: 14px">Status</th>
                                <th class="text-white" style="font-size: 14px">Jumlah Alat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transactions as $i => $trx)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $trx->user->name }}</td>
                                    <td>
                                        <ul style="margin: 0; padding-left: 15px;">
                                            @foreach ($trx->items as $item)
                                                <li>{{ $item->equipment->name }} - {{ $item->quantity }} buah</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($trx->borrowed_at)->format('d M Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($trx->returned_at)->format('d M Y') }}</td>
                                    <td>
                                        @php
                                            $statusClass =
                                                [
                                                    'BOOKING' => 'badge bg-warning text-dark',
                                                    'SEDANG_DIPINJAM' => 'badge bg-primary',
                                                    'SELESAI' => 'badge bg-success',
                                                    'DITOLAK' => 'badge bg-danger',
                                                ][$trx->status] ?? 'badge bg-secondary';
                                        @endphp
                                        <span class="{{ $statusClass }}">
                                            {{ ucfirst(strtolower(str_replace('_', ' ', $trx->status))) }}
                                        </span>
                                    </td>
                                    <td>{{ $trx->items->sum('quantity') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @elseif(request('month'))
                <div class="alert alert-info mt-3">
                    Tidak ada data peminjaman untuk bulan yang dipilih.
                </div>
            @endif
        </div>
    </div>
@endsection
