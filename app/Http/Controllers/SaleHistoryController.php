<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class SaleHistoryController extends Controller
{
    public function historyPenjualan()
    {
        $sales = Transaction::with(['payment', 'user', 'customer'])->orderBy('date', 'desc')->get();

        return view('admin.sales.history', ['sales' => $sales]);
    }
}
