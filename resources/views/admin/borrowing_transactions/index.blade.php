@extends('layouts.master')

@section('title', 'Data Peminjaman')

@section('dashboard', 'text-dark')
@section('equipment_category', 'text-dark')
@section('equipment_location', 'text-dark')
@section('equipment', 'text-dark')
@section('loans', 'active bg-gradient-dark text-white')
@section('repots', 'text-dark')
@section('settings', 'text-dark')
@section('user', 'text-dark')

@section('content')

    <div class="card my-4">
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
            <div
                class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center px-3">
                <h6 class="text-white text-capitalize">List Transaksi Peminjaman</h6>
                {{-- <a href="{{ route('admin.borrowing_transactions.create') }}" class="btn btn-sm btn-light text-dark">
                    + Tambah
                </a> --}}
            </div>
        </div>

        <div class="card-body px-4 pb-2">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show " role="alert">
                    <div class="text-white">{{ session('success') }}</div>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="alert" aria-label="Close">X</button>
                </div>
                <div class="">
                    <div class="bg-transparent text-opacity-0" style="font-size: 3px">.</div>
                </div>
            @endif
            <div class="table-responsive">
                <table id="datatable" class="table align-items-center mb-0">
                    <thead>
                        <tr>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">#</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama Peminjam
                            </th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tanggal Pinjam
                            </th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tanggal Kembali
                            </th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $index => $trx)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $trx->user->name ?? '-' }}</td>
                                <td>{{ $trx->borrowed_at ? \Carbon\Carbon::parse($trx->borrowed_at)->format('d M Y') : '-' }}
                                </td>
                                <td>
                                    {{ $trx->returned_at ? \Carbon\Carbon::parse($trx->returned_at)->format('d M Y') : '-' }}
                                    @if ($trx->status !== 'SELESAI' && $trx->returned_at && now()->gt($trx->returned_at))
                                        <span class="badge bg-danger ms-2">Terlambat</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $statusClass =
                                            [
                                                'BOOKING' => 'bg-warning text-dark',
                                                'SEDANG_DIPINJAM' => 'bg-info',
                                                'SELESAI' => 'bg-success',
                                                'DITOLAK' => 'bg-danger',
                                            ][$trx->status] ?? 'bg-secondary';
                                    @endphp
                                    <span
                                        class="badge {{ $statusClass }}">{{ ucfirst(strtolower(str_replace('_', ' ', $trx->status))) }}</span>
                                </td>
                                <td>
                                    {{-- <a href="{{ route('admin.borrowing_transactions.show', $trx->id) }}"
                                        class="btn btn-sm btn-info text-white">Detail</a> --}}

                                    <button class="btn btn-sm btn-info text-white btn-detail" data-id="{{ $trx->id }}">
                                        Detail
                                    </button>

                                    {{-- @if ($trx->status === 'BOOKING')
                                        <a href="{{ route('admin.borrowing_transactions.edit', $trx->id) }}"
                                            class="btn btn-sm btn-warning text-white">Edit</a>
                                    @endif --}}

                                    {{-- @if ($trx->status === 'DITOLAK')
                                        <form action="{{ route('admin.borrowing_transactions.destroy', $trx->id) }}"
                                            method="POST" class="d-inline form-delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    @endif --}}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal untuk Detail -->
    <div class="modal fade" id="modalDetailPeminjaman" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body" id="detailModalBody">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection


@section('scripts')

    <script>
        $(document).ready(function() {

            // Delegated binding
            $(document).on('click', '.btn-detail', function() {


                const id = $(this).data('id');
                console.log('Klik detail untuk ID:', id);
                $('#detailModalBody').html(`<div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>`);

                $('#modalDetailPeminjaman').modal('show');

                $.ajax({
                    url: `/admin/borrowing_transactions/${id}/modal`,
                    method: 'GET',
                    cache: false,
                    success: function(data) {
                        $('#detailModalBody').html(data);
                    },
                    error: function() {
                        $('#detailModalBody').html(
                            '<p class="text-danger">Gagal memuat data.</p>');
                    }
                });

            });

            // Bersihkan isi modal saat ditutup
            $('#modalDetailPeminjaman').on('hidden.bs.modal', function() {
                location.reload();
            });


        });
    </script>
@endsection
