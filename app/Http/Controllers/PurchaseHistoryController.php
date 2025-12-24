<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PurchaseHistoryController extends Controller
{
    public function historyPembayaran(Request $request)
    {
        $search = $request->input('search', '');
        $payments = Transaction::where('customer_id', Auth::id())->when($search, function ($query) use ($search) {
            return $query->whereHas('customer', function ($q) use ($search) {
                $q->where('customer_name', 'like', "%$search%");
            })->with(['customer', 'user', 'payment'])->orderBy('date', 'desc')->get(); 
        });

        return view('customer.payments.history', [
            'payments' => $payments, 
            'search' => $search,
        ]);
    }
}
