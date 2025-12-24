<?php

namespace App\Http\Controllers;

use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PrintPDFController extends Controller
{
    public function generatePDF(TransactionDetail $transaction_detail)
    {
        $transaction_detail = TransactionDetail::findOrFail($transaction_detail);

        $pdf = PDF::loadView('reports.transaction_detail', ['transaction_detail' => $transaction_detail]);

        return $pdf->download('transaction_detail_report.pdf');
    }
}
