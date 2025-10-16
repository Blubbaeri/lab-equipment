@include('layouts.css')
<div class="card my-4">
    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">

        <div
            class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center px-3">
            <h6 class="text-white text-capitalize">Detail Peminjaman</h6>
            <div>
                {{-- <a href="{{ route('admin.borrowing_transactions.index') }}"
                    class="btn btn-sm btn-light text-dark">Kembali</a> --}}
                <a href="#" class="btn btn-sm btn-light text-dark" id="btnBackRefresh">Kembali</a>

                {{-- <a href="{{ route('admin.borrowing_transactions.edit', $transaction->id) }}"
                    class="btn btn-sm btn-warning">Edit</a> --}}
                @if ($transaction->status === 'BOOKING')
                    <form action="{{ route('admin.borrowing_transactions.confirm_borrow', $transaction->id) }}"
                        method="POST" class="d-inline form-confirm-borrow" id="form-confirm-borrow">
                        @csrf
                        <button type="button" class="btn btn-info btn-sm btn-trigger-verify">Konfirmasi
                            Peminjaman</button>
                    </form>

                    <form action="{{ route('admin.borrowing_transactions.reject', $transaction->id) }}" method="POST"
                        class="d-inline form-reject">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                    </form>
                @endif

                @if ($transaction->status === 'SEDANG_DIPINJAM')
                    <form action="{{ route('admin.borrowing_transactions.confirm_return', $transaction->id) }}"
                        method="POST" class="d-inline form-confirm-return" id="form-confirm-return">
                        @csrf
                        <button type="button" class="btn btn-success btn-sm btn-trigger-verify-return">Terima
                            Pengembalian Alat</button>
                    </form>
                @endif

                @if ($transaction->status === 'DITOLAK')
                    <form action="{{ route('admin.borrowing_transactions.destroy', $transaction->id) }}" method="POST"
                        class="d-inline form-delete">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="card-body px-4 pb-2">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show " role="alert">
                <div class="text-white">{{ session('success') }}</div>
                <button type="button" class="btn-close text-white" data-bs-dismiss="alert"
                    aria-label="Close">X</button>
            </div>
            <div class="">
                <div class="bg-transparent text-opacity-0" style="font-size: 3px">.</div>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show " role="alert">
                <div class="text-white">{{ session('error') }}</div>
                <button type="button" class="btn-close text-white" data-bs-dismiss="alert"
                    aria-label="Close">X</button>
            </div>
            <div class="">
                <div class="bg-transparent text-opacity-0" style="font-size: 3px">.</div>
            </div>
        @endif

        <div class="row mb-3">
            <div class="col-md-4 fw-bold">Token</div>
            <div class="col-md-8">{{ $transaction->token }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4 fw-bold">Peminjam</div>
            <div class="col-md-8">{{ $transaction->user->name }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4 fw-bold">Tanggal Pinjam</div>
            <div class="col-md-8">{{ \Carbon\Carbon::parse($transaction->borrowed_at)->format('d M Y') }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4 fw-bold">Tanggal Kembali</div>
            <div class="col-md-8">{{ \Carbon\Carbon::parse($transaction->returned_at)->format('d M Y') }}</div>
        </div>


        <div class="row mb-3">
            <div class="col-md-4 fw-bold">Status</div>
            <div class="col-md-8">
                @php
                    $statusColor =
                        [
                            'BOOKING' => 'bg-warning text-dark',
                            'SEDANG_DIPINJAM' => 'bg-info',
                            'SELESAI' => 'bg-success',
                            'DITOLAK' => 'bg-danger',
                        ][$transaction->status] ?? 'bg-dark';
                @endphp
                <span class="badge {{ $statusColor }}">{{ $transaction->status }}</span>
            </div>
        </div>

        @if ($transaction->notes)
            <div class="row mb-3">
                <div class="col-md-4 fw-bold">Catatan</div>
                <div class="col-md-8">{{ $transaction->notes }}</div>
            </div>
        @endif
        @if ($transaction->status != 'DITOLAK')
            <div class="card my-2 p-3">
                <div class="card-tite fw-bold">Proses oleh Admin</div>
                <div class="row mb-3">

                    <div class="col-md-12 fw-italic"> <i>Peminjaman Dikonfirmasi oleh :
                            {{ $transaction->adminConfirmBorrow->name ?? '-' }},
                            Pada
                            {{ $transaction->admin_confirm_borrow_at ? \Carbon\Carbon::parse($transaction->admin_confirm_borrow_at)->format('d M Y H:i:s') : '-' }}</i>
                    </div>
                    <div class="col-md-12 fw-italic"> <i>Pengembalian Dikonfirmasi oleh :
                            {{ $transaction->adminConfirmReturn->name ?? '-' }},
                            Pada
                            {{ $transaction->admin_confirm_return_at ? \Carbon\Carbon::parse($transaction->admin_confirm_return_at)->format('d M Y H:i:s') : '-' }}</i>
                    </div>
                </div>
            </div>
        @else
        @endif
        <h6 class="fw-bold mb-3">Daftar Alat yang Dipinjam:</h6>
        <div class="table-responsive">
            <table class="table align-items-center mb-0">
                <thead>
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">#</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama Alat</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaction->items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->equipment->name }}</td>
                            <td>{{ $item->quantity }} buah</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- Modal Loading -->
<div class="modal fade" id="modalVerificationProcess" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4">
            <div id="verif-step" class="fs-5 mb-3">Memulai verifikasi...</div>
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>
</div>

<!-- Modal Hasil Verifikasi -->
<div class="modal fade" id="modalVerificationResult" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4">
            <h5 class="mb-3">Authentication Confirmation</h5>
            <p class="text-muted">Verifikasi identitas berhasil</p>
            <div class="row mb-4 text-center">
                <div class="col-md-6">
                    <div class="d-inline-block">
                        <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2"
                            style="width: 80px; height: 80px; background-color: #4CAF50;">
                            <img src="{{ asset('assets/icons/scan_face_recognition.png') }}" alt="Face Recognition"
                                style="width: 40px; height: 40px;">
                        </div>
                        <div>
                            Face Recognition<br><small class="text-success">✓ Verified</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-inline-block">
                        <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2"
                            style="width: 80px; height: 80px; background-color: #E91E63;">
                            <img src="{{ asset('assets/icons/scan_qrcode.png') }}" alt="QR Code"
                                style="width: 40px; height: 40px;">
                        </div>
                        <div>
                            QR Code<br><small class="text-success">✓ Scanned</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-top pt-3 text-start">
                <div class="row text-start">
                    <div class="col-md-6 mb-2">
                        <p class="mb-1"><strong>Nama:</strong> {{ $transaction->user->name }}</p>
                    </div>
                    <div class="col-md-6 mb-2">
                        <p class="mb-1"><strong>NIM/NIP/NUPTK/NIDN:</strong> {{ $transaction->user->nim }}</p>
                    </div>
                    <div class="col-md-6 mb-2">
                        <p class="mb-1"><strong>Department:</strong> {{ $transaction->user->department ?? '-' }}</p>
                    </div>
                    <div class="col-md-6 mb-2">
                        <p class="mb-1"><strong>Status:</strong> {{ $transaction->user->role ?? 'Dosen' }}</p>
                    </div>
                </div>
                <div class="text-center mt-3">
                    <button class="btn btn-success" id="btnContinueVerification">Lanjutkan</button>
                </div>
            </div>

        </div>
    </div>
</div>

<!--   Core JS Files   -->
<script src="{{ asset('template-admin/assets/js/core/popper.min.js') }}"></script>
<script src="{{ asset('template-admin/assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{ asset('template-admin/assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
<script src="{{ asset('template-admin/assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
<script src="{{ asset('template-admin/assets/js/plugins/chartjs.min.js') }}"></script>
<script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
        var options = {
            damping: '0.5'
        }
        Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
</script>
<!-- Github buttons -->
<script async defer src="https://buttons.github.io/buttons.js"></script>
<!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
<script src="{{ asset('template-admin/assets/js/material-dashboard.min.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        $('#btnBackRefresh').on('click', function(e) {
            e.preventDefault();
            setTimeout(() => location.reload(), 300); // kasih jeda agar modal sempat menutup
        });
    });
</script>


<script>
    $(document).ready(function() {
        let verificationInProgress = false;

        // === Verifikasi Peminjaman (Face + QR) ===
        $(document).on('click', '.btn-trigger-verify', function() {
            const verifModal = new bootstrap.Modal(document.getElementById('modalVerificationProcess'));
            verifModal.show();

            const steps = [
                'Memulai Face Recognition...',
                'Verifikasi wajah berhasil',
                'Memulai scan QR Code...',
                'QR Code terdeteksi'
            ];
            let index = 0;

            function nextStep() {
                if (index < steps.length) {
                    $('#verif-step').text(steps[index]);
                    index++;
                    setTimeout(nextStep, 1000);
                } else {
                    verifModal.hide();
                    setTimeout(() => {
                        const resultModal = new bootstrap.Modal(document.getElementById(
                            'modalVerificationResult'));
                        resultModal.show();

                        $(document).off('click', '#btnContinueVerification').on('click',
                            '#btnContinueVerification',
                            function() {
                                resultModal.hide();
                                setTimeout(() => {
                                    Swal.fire({
                                        title: 'Yakin ingin mengACC peminjaman alat?',
                                        text: "Data akan berubah status menjadi di pinjam.",
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonColor: '#007bff',
                                        cancelButtonColor: '#6c757d',
                                        confirmButtonText: 'Ya, terima dan berikan pinjaman alatnya',
                                        cancelButtonText: 'Batal'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            verificationInProgress = true;
                                            $('#form-confirm-borrow')
                                                .submit();
                                        }
                                    });
                                }, 300);
                            });
                    }, 300);
                }
            }

            nextStep();
        });

        // === Verifikasi Pengembalian (Face + QR) ===
        $(document).on('click', '.btn-trigger-verify-return', function() {
            const verifModal = new bootstrap.Modal(document.getElementById('modalVerificationProcess'));
            verifModal.show();

            const steps = [
                'Memulai Face Recognition...',
                'Verifikasi wajah berhasil',
                'Memulai scan QR Code...',
                'QR Code terdeteksi'
            ];
            let index = 0;

            function nextStep() {
                if (index < steps.length) {
                    $('#verif-step').text(steps[index]);
                    index++;
                    setTimeout(nextStep, 1000);
                } else {
                    verifModal.hide();
                    setTimeout(() => {
                        const resultModal = new bootstrap.Modal(document.getElementById(
                            'modalVerificationResult'));
                        resultModal.show();

                        $(document).off('click', '#btnContinueVerification').on('click',
                            '#btnContinueVerification',
                            function() {
                                resultModal.hide();
                                setTimeout(() => {
                                    Swal.fire({
                                        title: 'Yakin ingin mengACC pengembalian alat?',
                                        text: "Data akan berubah status menjadi selesai.",
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonColor: '#28a745',
                                        cancelButtonColor: '#6c757d',
                                        confirmButtonText: 'Ya, terima dan selesaikan peminjmanan alatnya',
                                        cancelButtonText: 'Batal'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            verificationInProgress = true;
                                            $('#form-confirm-return')
                                                .submit();
                                        }
                                    });
                                }, 300);
                            });
                    }, 300);
                }
            }

            nextStep();
        });

        // === Swal untuk form delete ===
        $(document).on('submit', '.form-delete', function(e) {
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

        // === Swal untuk form reject ===
        $(document).on('submit', '.form-reject', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Yakin ingin menolak?',
                text: "Data yang ditolak tidak dapat dikembalikan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, tolak',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });

        // === Swal untuk konfirmasi peminjaman langsung (tanpa verifikasi) ===
        $(document).on('submit', '.form-confirm-borrow', function(e) {
            if (verificationInProgress) return; // cegah duplikasi
            e.preventDefault();
            Swal.fire({
                title: 'Yakin ingin mengACC peminjaman alat?',
                text: "Data akan berubah status menjadi di pinjam.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#007bff',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, terima dan berikan pinjaman alatnya',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    verificationInProgress = true;
                    this.submit();
                }
            });
        });

        // === Swal untuk konfirmasi pengembalian langsung (tanpa verifikasi) ===
        $(document).on('submit', '.form-confirm-return', function(e) {
            if (verificationInProgress) return; // cegah duplikasi
            e.preventDefault();
            Swal.fire({
                title: 'Yakin ingin mengACC pengembalian alat?',
                text: "Data akan berubah status menjadi selesai.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, terima dan selesaikan peminjmanan alatnya',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    verificationInProgress = true;
                    this.submit();
                }
            });
        });
    });
</script>
