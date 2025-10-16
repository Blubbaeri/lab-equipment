<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman - {{ $monthName }} {{ $year }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <h2 style="text-align: center;">Laporan Peminjaman Alat</h2>
    <p>Bulan: <strong>{{ $monthName }} {{ $year }}</strong></p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Barang yang Dipinjam</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $i => $transaction)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $transaction->user->name }}</td>
                    <td>
                        <ul style="margin: 0; padding-left: 15px;">
                            @foreach ($transaction->items as $item)
                                <li>{{ $item->equipment->name }} - {{ $item->quantity }} buah</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($transaction->borrowed_at)->translatedFormat('d F Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($transaction->returned_at)->translatedFormat('d F Y') }}</td>
                    <td>
                        @php
                            $status = $transaction->status ?? 'Belum dikembalikan';
                        @endphp
                        {{ ucfirst($status) }}
                    </td>
                    <td>{{ $transaction->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data peminjaman untuk bulan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
