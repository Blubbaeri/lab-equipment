<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipment;
Use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\BorrowingTransaction;
class DashboardAdminController extends Controller
{

public function index()
{
    // Jumlah total alat
    $equipmentsCount = Equipment::sum('quantity_total');

    // Jumlah alat tersedia
    $availableEquipmentsCount = Equipment::sum('quantity_available');

    // Jumlah alat dipinjam
    $borrowedEquipmentsCount = $equipmentsCount - $availableEquipmentsCount;

    // Jumlah alat dalam maintenance
    $maintainedEquipmentsCount = Equipment::where('status', 'maintenance')->sum('quantity_total');

    // Jumlah alat yang ditambahkan bulan ini
    $startOfMonth = Carbon::now()->startOfMonth();
    $endOfMonth = Carbon::now()->endOfMonth();
    $newEquipmentsThisMonth = Equipment::whereBetween('created_at', [$startOfMonth, $endOfMonth])->sum('quantity_total');

    // Persentase alat tersedia
    $availablePercentage = $equipmentsCount > 0 ? round(($availableEquipmentsCount / $equipmentsCount) * 100, 2) : 0;

    // Peminjaman hari ini dan kemarin
    $today = Carbon::today();
    $yesterday = Carbon::yesterday();

    $today = Carbon::today();
    $yesterday = Carbon::yesterday();

    // Jumlah alat dipinjam hari ini (jumlah quantity)
    $borrowedQtyToday = DB::table('borrowing_transaction_items')
        ->join('borrowing_transactions', 'borrowing_transaction_items.transaction_id', '=', 'borrowing_transactions.id')
        ->whereDate('borrowing_transactions.borrowed_at', $today)
        ->where('status', '!=', 'BOOKING') // Pastikan hanya menghitung yang belum dikembalikan
        ->where('status', '!=', 'DITOLAK')
        ->sum('borrowing_transaction_items.quantity');

    // Jumlah alat dipinjam kemarin (jumlah quantity)
    $borrowedQtyYesterday = DB::table('borrowing_transaction_items')
        ->join('borrowing_transactions', 'borrowing_transaction_items.transaction_id', '=', 'borrowing_transactions.id')
        ->whereDate('borrowing_transactions.borrowed_at', $yesterday)
        ->where('status', '!=', 'BOOKING') // Pastikan hanya menghitung yang belum dikembalikan
        ->where('status', '!=', 'DITOLAK')
        ->sum('borrowing_transaction_items.quantity');

    // Perubahan jumlah alat dipinjam
    $borrowedQtyChange = $borrowedQtyToday - $borrowedQtyYesterday;

    $transactions = BorrowingTransaction::with('user', 'adminConfirmBorrow', 'adminConfirmReturn')
            ->where('status', 'BOOKING')
            ->orderByDesc('borrowed_at')
            ->get();


    return view('admin.dashboard', compact(
        'equipmentsCount',
        'availableEquipmentsCount',
        'borrowedEquipmentsCount',
        'maintainedEquipmentsCount',
        'newEquipmentsThisMonth',
        'availablePercentage',
        'borrowedQtyChange',
        'transactions',
    ));
}

}