@extends('layouts.master')

@section('title', 'Tambah Peminjaman')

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
            <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">Tambah Peminjaman</h6>
            </div>
        </div>

        <div class="card-body px-3 pt-4 pb-2">

            {{-- Notifikasi Error --}}
            @if (session('error'))
                <div class="alert alert-danger text-white">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger text-white">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.borrowing_transactions.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="user_id" class="form-label">Peminjam</label>
                    <select name="user_id" class="form-control border border-light px-3 py-2" required>
                        <option value="">-- Pilih Peminjam --</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="borrowed_at" class="form-label">Tanggal Pinjam</label>
                    <input type="datetime-local" name="borrowed_at" class="form-control border border-light px-3 py-2"
                        value="{{ old('borrowed_at') }}" required>

                </div>

                <div class="mb-3">
                    <label for="returned_at" class="form-label">Tanggal Kembali</label>
                    <input type="datetime-local" name="returned_at" class="form-control border border-light px-3 py-2"
                        value="{{ old('returned_at') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Barang yang Dipinjam</label>
                    <div id="items-container">
                        @php
                            $oldItems = old('items', [['equipment_id' => '', 'quantity' => '']]);
                        @endphp

                        @foreach ($oldItems as $index => $item)
                            <div class="row mb-2 item-row">
                                <div class="col-md-7">
                                    <select name="items[{{ $index }}][equipment_id]"
                                        class="form-control border border-light px-3 py-2" required>
                                        <option value="">-- Pilih Alat --</option>
                                        @foreach ($equipments as $equipment)
                                            <option value="{{ $equipment->id }}"
                                                data-available="{{ $equipment->quantity_available }}"
                                                {{ $item['equipment_id'] == $equipment->id ? 'selected' : '' }}>
                                                {{ $equipment->name }} - Tersedia: {{ $equipment->quantity_available }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <input type="number" name="items[{{ $index }}][quantity]"
                                        class="form-control border border-light px-3 py-2" placeholder="Jumlah"
                                        min="1" value="{{ $item['quantity'] }}" required>
                                </div>
                                <div class="col-md-1 d-flex align-items-center">
                                    <button type="button"
                                        class="btn btn-danger btn-sm remove-item {{ $index === 0 ? 'd-none' : '' }}">x</button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" class="btn btn-primary btn-sm" id="add-item">Tambah Barang</button>
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">Catatan</label>
                    <textarea name="notes" class="form-control border border-light px-3 py-2">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="{{ route('admin.borrowing_transactions.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        let itemIndex = {{ count(old('items', [['equipment_id' => '', 'quantity' => '']])) }};
        // Fungsi validasi jumlah
        function validateQuantity(selectEl, quantityEl) {
            const selectedOption = selectEl.options[selectEl.selectedIndex];
            const available = parseInt(selectedOption.getAttribute('data-available')) || 0;
            const quantity = parseInt(quantityEl.value) || 0;

            if (quantity > available) {
                alert(`Jumlah yang dimasukkan (${quantity}) melebihi stok tersedia (${available}).`);
                quantityEl.value = available > 0 ? available : 1;
            }
        }

        // Event listener untuk setiap row baru dan lama
        function attachValidationListener(row) {
            const selectEl = row.querySelector('select');
            const quantityEl = row.querySelector('input[type="number"]');

            selectEl.addEventListener('change', () => {
                validateQuantity(selectEl, quantityEl);
            });

            quantityEl.addEventListener('input', () => {
                validateQuantity(selectEl, quantityEl);
            });
        }

        // Pasang validasi pada baris awal
        document.querySelectorAll('.item-row').forEach(row => {
            attachValidationListener(row);
        });

        // Tambah barang baru
        document.getElementById('add-item').addEventListener('click', function() {
            const container = document.getElementById('items-container');
            const row = document.createElement('div');
            row.classList.add('row', 'mb-2', 'item-row');
            row.innerHTML = `
            <div class="col-md-7">
                <select name="items[${itemIndex}][equipment_id]" class="form-control border border-light px-3 py-2" required>
                    <option value="">-- Pilih Alat --</option>
                    @foreach ($equipments as $equipment)
                        <option value="{{ $equipment->id }}" data-available="{{ $equipment->quantity_available }}">
                            {{ $equipment->name }} - Tersedia: {{ $equipment->quantity_available }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <input type="number" name="items[${itemIndex}][quantity]" class="form-control border border-light px-3 py-2"
                    placeholder="Jumlah" min="1" required>
            </div>
            <div class="col-md-1 d-flex align-items-center">
                <button type="button" class="btn btn-danger btn-sm remove-item">x</button>
            </div>
        `;
            container.appendChild(row);
            attachValidationListener(row); // pasang validasi di baris baru
            itemIndex++;
        });

        // Hapus item
        document.getElementById('items-container').addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-item')) {
                e.target.closest('.item-row').remove();
            }
        });
    </script>
@endsection
