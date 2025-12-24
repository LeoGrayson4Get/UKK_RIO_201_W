<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MarketPlaceController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function buy(Request $request, $product_code)
    {
        $request->validate([
            'payment_id' => 'required|exists:payments,payment_id',
            'amount' => 'required|numeric|min:1',
        ]);

        DB::beginTransaction();

        try {
            $product = Product::where('product_code', $product_code)->firstOrFail();

            $amount = $request->amount;

            if ($product->product_stock < $amount) {
                throw new \Exception("Stok barang tidak mencukupi untuk: " . $product->product_name);
            }

            $sub_total = $product->product_price * $request->amount;
            $pajak = $sub_total * 0.1;
            $total = $sub_total + $pajak;

            $customerId = Auth::guard('customer')->check() ? Auth::guard('customer')->id() : null;
            $userId = Auth::guard('web')->check() ? Auth::guard('web')->id() : null;

            $transaction = Transaction::create([
                'customer_id' => $customerId,
                'user_id' => $userId,
                'payment_id' => $request->payment_id,
                'date' => now(),
                'total' => $total,
                'transaction_status' => 'Selesai'
            ]);

            TransactionDetail::create([
                'product_code' => $product->product_code,
                'transaction_id' => $transaction->transaction_id,
                'amount' => $request->amount,
                'unit_price' => $product->product_price,
                'sub_total' => $sub_total,
            ]);

            $product->decrement('product_stock', $amount);

            DB::commit();

            // if (Auth::guard('customer')->check()) {
            //     return redirect()->route('customer.purchase.history')->with('success', 'Transaksi berhasil!');
            // } elseif (Auth::guard('web')->check()) {
            //     return redirect()->route('transactions.salesHistory')->with('success', 'Transaksi berhasil!');
            // } 

            if (Auth::guard('web')->check()) {
                return redirect()->route('transactions.salesHistory')->with('success', 'Transaksi berhasil!');
            } elseif (Auth::guard('customer')->check()) {
                return redirect()->route('customer.purchase.history')->with('success', 'Transaksi berhasil!');
            } 
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Transaksi gagal: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($product_code)
    {
        $product = Product::with('category')->where('product_code', $product_code)->firstOrFail();
        $payments = Payment::all();

        return view('marketplace.show', [
            'product' => $product,
            'payments' => $payments,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
