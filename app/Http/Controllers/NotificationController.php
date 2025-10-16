<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function read($id)
{
    $notif = \App\Models\Notification::where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

    $notif->is_read = true;
    $notif->save();

    return redirect()->route('admin.borrowing_transactions.show', $notif->borrowing_transaction_id);
}

}
