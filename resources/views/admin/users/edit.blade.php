@extends('layouts.master')

@section('title', 'Edit User')

@section('dashboard', 'text-dark')
@section('equipment_category', 'text-dark')
@section('equipment_location', 'text-dark')
@section('equipment', 'text-dark')
@section('loans', 'text-dark')
@section('repots', 'text-dark')
@section('settings', 'text-dark')
@section('user', 'active bg-gradient-dark text-white')

@section('content')
    <div class="card my-4">
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
            <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">Edit User</h6>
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

            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mt-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name"
                        class="form-control border border-light px-3 py-2 @error('name') is-invalid @enderror"
                        value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mt-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                        class="form-control border border-light px-3 py-2 @error('email') is-invalid @enderror"
                        value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mt-3">
                    <label class="form-label">Password Baru (Opsional)</label>
                    <input type="password" name="password"
                        class="form-control border border-light px-3 py-2 @error('password') is-invalid @enderror">
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mt-3">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control border border-light px-3 py-2">
                </div>

                <div class="mt-3">
                    <label class="form-label">Role</label>
                    <select name="role"
                        class="form-control border border-light px-3 py-2 @error('role') is-invalid @enderror" required>
                        @foreach (['admin', 'mahasiswa', 'dosen', 'staff'] as $role)
                            <option value="{{ $role }}" {{ old('role', $user->role) == $role ? 'selected' : '' }}>
                                {{ ucfirst($role) }}</option>
                        @endforeach
                    </select>
                    @error('role')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mt-3">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim"
                        class="form-control border border-light px-3 py-2 @error('nim') is-invalid @enderror"
                        value="{{ old('nim', $user->nim) }}">
                    @error('nim')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mt-3">
                    <label class="form-label">Departemen</label>
                    <input type="text" name="department"
                        class="form-control border border-light px-3 py-2 @error('department') is-invalid @enderror"
                        value="{{ old('department', $user->department) }}">
                    @error('department')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-dark">Update</button>
                </div>
            </form>
        </div>
    </div>
@endsection
