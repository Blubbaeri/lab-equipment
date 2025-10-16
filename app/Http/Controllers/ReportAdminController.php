<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\BorrowingTransaction;
use App\Models\BorrowingTransactionItem;
use App\Models\Equipment;
use Illuminate\Support\Facades\DB;


class ReportAdminController extends Controller
{
    //
    public function index(Request $request)
    {
        $transactions = [];

        if ($request->has('month')) {
            [$year, $month] = explode('-', $request->month);

            $transactions = BorrowingTransaction::with(['user', 'items'])
                ->whereYear('borrowed_at', $year)
                ->whereMonth('borrowed_at', $month)
                ->get();
        }

        return view('admin.reports.index', compact('transactions'));
    }



    public function print(Request $request)
{
    $request->validate([
        'month' => 'required|date_format:Y-m'
    ]);

    [$year, $month] = explode('-', $request->month);

    $transactions = BorrowingTransaction::with(['user', 'items'])
        ->whereYear('borrowed_at', $year)
        ->whereMonth('borrowed_at', $month)
        ->get();

    $monthName = \Carbon\Carbon::createFromDate($year, (int)$month, 1)->translatedFormat('F');

    $pdf = Pdf::loadView('admin.reports.print', [
        'transactions' => $transactions,
        'monthName' => $monthName,
        'year' => $year
    ])->setPaper('A4', 'portrait');

    return $pdf->stream('laporan_peminjaman_'.$month.'_'.$year.'.pdf');
}



}
