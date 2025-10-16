@extends('layouts.master')

@section('title', 'List Kategori Alat')

@section('dashboard', 'text-dark')
@section('equipment_category', 'active bg-gradient-dark text-white')
@section('equipment_location', 'text-dark')
@section('equipment', 'text-dark')
@section('loans', 'text-dark')
@section('repots', 'text-dark')
@section('settings', 'text-dark')
@section('user', 'text-dark')

@section('content')



    <div class="card my-4">
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
            <div
                class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center px-3">
                <h6 class="text-white text-capitalize">Kategori Alat</h6>
                <a href="{{ route('admin.equipment_categories.create') }}" class="btn btn-sm btn-light text-dark">+
                    Tambah</a>
            </div>
        </div>

        <div class="card-body px-4 pb-4">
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
                <table class="table align-items-center mb-0" id="datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $index => $cat)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $cat->name }}</td>
                                <td>{{ $cat->description }}</td>
                                <td>{{ $cat->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.equipment_categories.edit', $cat->id) }}"
                                        class="btn btn-sm btn-warning btn-rounded text-white me-1">Edit</a>

                                    <form action="{{ route('admin.equipment_categories.destroy', $cat->id) }}"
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
