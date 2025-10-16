@extends('layouts.master')

@section('title', 'Tambah Alat')

@section('dashboard', 'text-dark')
@section('equipment_category', 'text-dark')
@section('equipment_location', 'text-dark')
@section('equipment', 'active bg-gradient-dark text-white')
@section('loans', 'text-dark')
@section('repots', 'text-dark')
@section('settings', 'text-dark')
@section('user', 'text-dark')

@section('content')
    <div class="card my-4">
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
            <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">Tambah Alat</h6>
            </div>
        </div>

        <div class="card-body px-4 pb-4">
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('admin.equipments.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Upload Gambar --}}
                <div class="mt-4">
                    <label class="form-label">Foto Alat (Opsional)</label>
                    <input type="file" name="image_url"
                        class="form-control border border-light px-3 py-2 @error('image_url') is-invalid @enderror"
                        accept="image/*">
                </div>
                @error('image_url')
                    <small class="text-danger">{{ $message }}</small>
                @enderror


                {{-- Nama Alat --}}
                <div class="mt-3">
                    <label class="form-label">Nama Alat</label>
                    <input type="text" name="name"
                        class="form-control border border-light px-3 py-2 @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" required autofocus>
                </div>
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                {{-- Kategori --}}
                <div class="mt-4">
                    <label class="form-label">Kategori</label>
                    <select name="category_id"
                        class="form-control border border-light px-3 py-2 @error('category_id') is-invalid @enderror"
                        required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                @error('category_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                {{-- Lokasi --}}
                <div class="mt-4">
                    <label class="form-label">Lokasi</label>
                    <select name="location_id"
                        class="form-control border border-light px-3 py-2 @error('location_id') is-invalid @enderror"
                        required>
                        <option value="">-- Pilih Lokasi --</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}"
                                {{ old('location_id') == $location->id ? 'selected' : '' }}>
                                {{ $location->name }}</option>
                        @endforeach
                    </select>
                </div>
                @error('location_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                {{-- Deskripsi --}}
                <div class="mt-4">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" rows="3"
                        class="form-control border border-light rounded px-3 py-2 @error('description') is-invalid @enderror"
                        placeholder="Opsional">{{ old('description') }}</textarea>
                </div>
                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                {{-- Jumlah Total --}}
                <div class="mt-4">
                    <label class="form-label">Jumlah Total</label>
                    <input type="number" name="quantity_total"
                        class="form-control border border-light px-3 py-2 @error('quantity_total') is-invalid @enderror"
                        value="{{ old('quantity_total') }}" required min="0">
                </div>
                @error('quantity_total')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                {{-- Jumlah Tersedia --}}
                <div class="mt-4">
                    <label class="form-label">Jumlah Tersedia</label>
                    <input type="number" name="quantity_available"
                        class="form-control border border-light px-3 py-2 @error('quantity_available') is-invalid @enderror"
                        value="{{ old('quantity_available') }}" required min="0">
                </div>
                @error('quantity_available')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                {{-- Status --}}
                <div class="mt-4">
                    <label class="form-label">Status</label>
                    <select name="status"
                        class="form-control border border-light px-3 py-2 @error('status') is-invalid @enderror" required>
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Maintenance
                        </option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                @error('status')
                    <small class="text-danger">{{ $message }}</small>
                @enderror


                {{-- Tombol --}}
                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('admin.equipments.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-dark">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
