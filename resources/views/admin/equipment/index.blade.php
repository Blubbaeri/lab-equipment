@extends('layouts.master')

@section('title', 'List Alat')

@section('dashboard', 'text-dark')
@section('equipment_category', 'text-dark')
@section('equipment_location', 'text-dark')
@section('equipment', 'active bg-gradient-dark text-white')
@section('loans', 'text-dark')
@section('repots', 'text-dark')
@section('settings', 'text-dark')
@section('user', 'text-dark')
@section('styles')
    <style>
        .modal-body p {
            word-break: break-word;
            white-space: normal;
        }

        .modal .img-fluid {
            max-width: 100%;
            height: auto;
        }

        .modal-dialog {
            max-width: 700px;
        }

        @media (max-width: 768px) {
            .modal-dialog {
                max-width: 95%;
            }
        }
    </style>

@endsection

@section('content')


    <div class="card my-4">
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
            <div
                class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center px-3">
                <h6 class="text-white text-capitalize">List Alat</h6>
                <a href="{{ route('admin.equipments.create') }}" class="btn btn-sm btn-light text-dark">+
                    Tambah</a>
            </div>
        </div>

        <div class="card-body px-4 pb-2">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show " role="alert">
                    <div class="text-white">{{ session('success') }}</div>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="alert" aria-label="Close">X
                    </button>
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
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ID Alat</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama Alat</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kategori</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Lokasi</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Total</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tersedia</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($equipments as $index => $equipment)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $equipment->id }}</td>
                                <td>{{ $equipment->name }}</td>
                                <td>{{ $equipment->category->name ?? '-' }}</td>
                                <td>{{ $equipment->location->name ?? '-' }}</td>
                                <td>{{ $equipment->quantity_total }}</td>
                                <td>{{ $equipment->quantity_available }}</td>
                                <td>
                                    @php
                                        $badgeClass =
                                            [
                                                'active' => 'bg-success',
                                                'maintenance' => 'bg-danger',
                                                'inactive' => 'bg-secondary',
                                            ][$equipment->status] ?? 'bg-secondary';
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ ucfirst($equipment->status) }}</span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal"
                                        data-bs-target="#detailModal{{ $equipment->id }}">
                                        Detail
                                    </button>

                                    {{-- Modal --}}
                                    <div class="modal fade" id="detailModal{{ $equipment->id }}" tabindex="-1"
                                        aria-labelledby="detailModalLabel{{ $equipment->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="detailModalLabel{{ $equipment->id }}">
                                                        Detail Alat</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <img src="{{ $equipment->image_url ? asset('storage/' . $equipment->image_url) : asset('assets/images/404.png') }}"
                                                                class="img-fluid rounded" alt="Foto Alat">
                                                        </div>
                                                        <div class="col-md-8">
                                                            <p><strong>ID:</strong> {{ $equipment->id }}</p>
                                                            <p><strong>Nama Alat:</strong> {{ $equipment->name }}</p>
                                                            <p><strong>Kategori:</strong>
                                                                {{ $equipment->category->name ?? '-' }}</p>
                                                            <p><strong>Lokasi:</strong>
                                                                {{ $equipment->location->name ?? '-' }}</p>
                                                            <p><strong>Deskripsi:</strong> {{ $equipment->description }}
                                                            </p>
                                                            <p><strong>Total:</strong> {{ $equipment->quantity_total }}</p>
                                                            <p><strong>Tersedia:</strong>
                                                                {{ $equipment->quantity_available }}</p>
                                                            <p><strong>Status:</strong>
                                                                <span
                                                                    class="badge {{ $badgeClass }}">{{ ucfirst($equipment->status) }}</span>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <a href="{{ route('admin.equipments.edit', $equipment->id) }}"
                                                        class="btn btn-warning">Edit</a>
                                                    <form action="{{ route('admin.equipments.destroy', $equipment->id) }}"
                                                        method="POST" class="d-inline form-delete">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                                    </form>
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Tutup</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- End Modal --}}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{-- DataTable & SweetAlert --}}
    <script>
        $(document).ready(function() {

            $('.form-delete').on('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data yang dihapus tidak dapat dikembalikan.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        });
    </script>
@endsection
