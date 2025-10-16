<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BorrowingTransaction;
use App\Models\BorrowingTransactionItem;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\Notification;

class BorrowingTransactionAdminController extends Controller
{
    public function index()
    {
        $transactions = BorrowingTransaction::with('user', 'adminConfirmBorrow', 'adminConfirmReturn')
            ->where('status', '!=', 'BOOKING')
            ->where('status', '!=', 'DITOLAK')
            ->orderBy('borrowed_at', 'desc')
            ->get();

        return view('admin.borrowing_transactions.index', compact('transactions'));
    }

    public function show($id)
    {
        $transaction = BorrowingTransaction::with(['user', 'items.equipment',  'adminConfirmBorrow', 'adminConfirmReturn'])->findOrFail($id);
        return view('admin.borrowing_transactions.show', compact('transaction'));
        //  return view('admin.borrowing_transactions.partials.show-content', compact('transaction'));
    }

     public function showModal($id)
    {
        $transaction = BorrowingTransaction::with(['user', 'items.equipment',  'adminConfirmBorrow', 'adminConfirmReturn'])->findOrFail($id);
        // return view('admin.borrowing_transactions.show', compact('transaction'));
         return view('admin.borrowing_transactions.partials.show-content', compact('transaction'));
    }

    public function create()
    {
        $users = User::orderBy('name')->get(); // jika admin bisa memilih user
        $equipments = Equipment::all();

        return view('admin.borrowing_transactions.create', compact('users', 'equipments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'borrowed_at' => 'required|date',
            'returned_at' => 'required|date|after_or_equal:borrowed_at',
            'items' => 'required|array',
            'items.*.equipment_id' => 'required|exists:equipments,id',
            'items.*.quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            // Validasi stok tersedia
            foreach ($request->items as $item) {
                $equipment = Equipment::findOrFail($item['equipment_id']);
                if ($item['quantity'] > $equipment->quantity_available) {
                    $message = 'Stok tersedia untuk "' . $equipment->name . '" hanya ' . $equipment->quantity_available . '.';
                    //dd($message); // Ganti dengan redirect atau flash message jika perlu
                    return redirect()->back()->withInput()->with('error', $message);

                }
            }

            $transaction = BorrowingTransaction::create([
                'token' => uniqid('trx_'),
                'qr_code_token' => uniqid('trx_'),
                'qr_code_expires_at' => now()->addHours(24),
                'user_id' => $request->user_id,
                'borrowed_at' => $request->borrowed_at,
                'returned_at' => $request->returned_at,
                'admin_confirm_borrow_at' => null,
                'admin_confirm_return_at' => null,
                'status' => 'BOOKING',
                'notes' => $request->notes,
            ]);

            foreach ($request->items as $item) {
                BorrowingTransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'equipment_id' => $item['equipment_id'],
                    'quantity' => $item['quantity'],
                ]);
            }
            $adminUsers = User::where('role', 'admin')->get(); // ganti jika nama rolenya berbeda
            foreach ($adminUsers as $admin) {
                Notification::create([
                    'user_id' => $admin->id,
                    'borrowing_transaction_id' => $transaction->id,
                    'title' => 'Peminjaman Baru',
                    'message' => 'Ada peminjaman baru dari ' . $transaction->user->name . '.',
                    'is_read' => false,
                ]);
            }

            DB::commit();
            return redirect()->route('admin.borrowing_transactions.index')->with('success', 'Transaksi peminjaman berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan data: ' . $e->getMessage());
        }
    }

    public function confirmBorrow($id)
    {
        DB::beginTransaction();
        try {
            $transaction = BorrowingTransaction::with('items')->findOrFail($id);

            foreach ($transaction->items as $item) {
                $equipment = Equipment::findOrFail($item->equipment_id);

                // Validasi stok tersedia
                if ($equipment->quantity_available < $item->quantity) {
            DB::commit();
                    // Jika stok tidak mencukupi, rollback dan beri pesan error
                    return back()->with('error', "Stok tidak mencukupi untuk {$equipment->name}. Tersedia: {$equipment->quantity_available}");
                }

                // Kurangi stok tersedia
                $equipment->quantity_available -= $item->quantity;
                $equipment->save();
            }

            $transaction->status = 'SEDANG_DIPINJAM';
            $transaction->admin_confirm_borrow_at = now();
            $transaction->admin_confirm_borrow_id = auth()->id();
            $transaction->save();

            DB::commit();
            return back()->with('success', 'Peminjaman berhasil dikonfirmasi.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat konfirmasi peminjaman.');
        }
    }


        public function confirmReturn($id)
    {
        DB::beginTransaction();
        try {
            $transaction = BorrowingTransaction::with('items')->findOrFail($id);

            if ($transaction->status === 'SELESAI') {
                return back()->with('error', 'Transaksi ini sudah dikembalikan sebelumnya.');
            }

            foreach ($transaction->items as $item) {
                $equipment = Equipment::findOrFail($item->equipment_id);

                // Tambahkan kembali stok
                $equipment->quantity_available += $item->quantity;
                $equipment->save();
            }

            $transaction->status = 'SELESAI';
            $transaction->admin_confirm_return_at = now();
            $transaction->admin_confirm_return_id = auth()->id();
            $transaction->save();

            DB::commit();
            return back()->with('success', 'Pengembalian berhasil dikonfirmasi.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat konfirmasi pengembalian.');
        }
    }





    public function rejectBooking($id)
    {
        try {
            $transaction = BorrowingTransaction::findOrFail($id);
            $transaction->status = 'DITOLAK'; // Kamu bisa tambahkan enum DITOLAK jika diperlukan
            $transaction->notes = 'Booking ditolak karena stok tidak mencukupi.';
            $transaction->save();

            return back()->with('success', 'Booking berhasil ditolak.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menolak booking.');
        }
    }

    public function edit($id)
    {
        $borrowing = BorrowingTransaction::with('items.equipment')->findOrFail($id);
        // dd($borrowing); // Untuk debugging, bisa dihapus nanti
        $equipments = Equipment::all(); // jika mau ditampilkan di edit form
        $users = User::all();

        return view('admin.borrowing_transactions.edit', compact('borrowing', 'equipments', 'users'));
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'borrowed_at' => 'required|date',
        'returned_at' => 'required|date|after_or_equal:borrowed_at',
        'items' => 'required|array',
        'items.*.equipment_id' => 'required|exists:equipments,id',
        'items.*.quantity' => 'required|integer|min:1',
        'notes' => 'nullable|string',
    ]);

    DB::beginTransaction();

    try {
        $transaction = BorrowingTransaction::findOrFail($id);

        // Ambil item sebelumnya untuk mengembalikan stok
        $oldItems = $transaction->items;
        foreach ($oldItems as $item) {
            $equipment = Equipment::findOrFail($item->equipment_id);
            $equipment->quantity_available += $item->quantity;
            $equipment->save();
        }

        // Hapus item sebelumnya
        $transaction->items()->delete();

        // Validasi dan update stok untuk item baru
        foreach ($request->items as $item) {
            $equipment = Equipment::findOrFail($item['equipment_id']);

            // Jika quantity yang baru > stok yang tersedia
            if ($item['quantity'] > $equipment->quantity_available) {
                DB::rollBack();
                $message = 'Stok tersedia untuk "' . $equipment->name . '" hanya ' . $equipment->quantity_available . '.';
                return redirect()->back()->withInput()->with('error', $message);
            }

            // Kurangi stok
            $equipment->quantity_available -= $item['quantity'];
            $equipment->save();

            // Simpan item baru
            BorrowingTransactionItem::create([
                'transaction_id' => $transaction->id,
                'equipment_id' => $item['equipment_id'],
                'quantity' => $item['quantity'],
            ]);
        }

        // Update data transaksi
        $transaction->update([
            'user_id' => $request->user_id,
            'borrowed_at' => $request->borrowed_at,
            'returned_at' => $request->returned_at,
            'notes' => $request->notes,
            // Status atau QR code tidak diubah di sini
        ]);

        DB::commit();
        return redirect()->route('admin.borrowing_transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
    }
}


    public function destroy($id)
    {
        $transaction = BorrowingTransaction::findOrFail($id);

        if ($transaction->status !== 'DITOLAK') {
            return redirect()->back()->with('error', 'Transaksi hanya dapat dihapus jika statusnya DITOLAK.');
        }

        $transaction->delete();

        return redirect()->route('admin.borrowing_transactions.index')->with('success', 'Transaksi berhasil dihapus.');
    }



}