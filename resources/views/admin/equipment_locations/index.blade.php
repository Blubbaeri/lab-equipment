@extends('layouts.master')

@section('title', 'List Lokasi Alat')

@section('dashboard', 'text-dark')
@section('equipment_category', 'text-dark')
@section('equipment_location', 'active bg-gradient-dark text-white')
@section('equipment', 'text-dark')
@section('loans', 'text-dark')
@section('repots', 'text-dark')
@section('settings', 'text-dark')
@section('user', 'text-dark')

@section('content')


    <div class="card my-4">
        <div
            class="card-header d-flex justify-content-between align-items-center p-0 position-relative mt-n4 mx-3 z-index-2">
            <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 w-100 d-flex justify-content-between px-4">
                <h6 class="text-white text-capitalize">Lokasi Alat</h6>
                <a href="{{ route('admin.equipment_locations.create') }}" class="btn btn-sm btn-light text-dark">
                    + Tambah Lokasi
                </a>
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
            <div class="table-responsive p-3">
                <table id="datatable" class="table align-items-center mb-0">
                    <thead>
                        <tr>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">#</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Description</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Created At</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($locations as $index => $location)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $location->name }}</td>
                                <td>{{ $location->description }}</td>
                                <td>{{ $location->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.equipment_locations.edit', $location->id) }}"
                                        class="btn btn-sm btn-warning btn-rounded text-white me-1">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.equipment_locations.destroy', $location->id) }}"
                                        method="POST" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-danger btn-rounded btn-delete">
                                            Hapus
                                        </button>
                                    </form>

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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.btn-delete');

            deleteButtons.forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    const form = this.closest('form');

                    Swal.fire({
                        title: 'Yakin ingin menghapus?',
                        text: "Data tidak bisa dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endsection
