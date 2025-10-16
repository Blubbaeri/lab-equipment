    @extends('layouts.master')

    @section('title', 'Add Kategori Alat')

    @section('dashboard', 'text-dark')
    @section('equipment_location', 'text-dark')
    @section('equipment_category', 'active bg-gradient-dark text-white')
    @section('equipment', 'text-dark')
    @section('loans', 'text-dark')
    @section('repots', 'text-dark')
    @section('settings', 'text-dark')
    @section('user', 'text-dark')

    @section('content')
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">Tambah Kategori Alat</h6>
                </div>
            </div>

            <div class="card-body px-4 pb-4">
                <form action="{{ route('admin.equipment_categories.store') }}" method="POST">
                    @csrf

                    {{-- Nama Lokasi --}}
                    <div class="mt-3">
                        <label class="form-label">Nama Lokasi</label>
                        <input type="text" name="name"
                            class="form-control border border-light px-3 py-2 @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" required autofocus>
                    </div>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    {{-- Deskripsi --}}
                    <div class="mt-4">
                        <label class="form-label text-sm mb-1">Deskripsi</label>
                        <textarea name="description" rows="3"
                            class="form-control border border-light rounded px-3 py-2 @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>


                    </div>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    {{-- Tombol --}}
                    <div class="d-flex justify-content-end mt-4">
                        <a href="{{ route('admin.equipment_categories.index') }}" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-dark">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endsection
