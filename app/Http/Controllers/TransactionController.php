<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

use function Ramsey\Uuid\v1;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search', '');

        // Ambil semua produk aktif untuk ditampilkan sebagai katalog (jika dibutuhkan semua role)
        $products = Product::where('availability_status', '!=', 'Habis')->with('category')->get();

        // Cek role
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();

            // ADMIN
            if ($user->role === 'Admin') {
                $transactions = Transaction::with(['user', 'payment', 'customer'])->latest('date')->get();
                $transaction_details = TransactionDetail::with('transaction', 'product')->get();

                return view('transactions.index', [
                    'transactions' => $transactions,
                    'products' => $products,
                    'transaction_details' => $transaction_details,
                ]);
            }

            // OWNER
            if ($user->role === 'Owner') {
                $transactions = Transaction::where('user_id', $user->id)
                    ->when($search, function ($query) use ($search) {
                        $query->whereHas('user', function ($q) use ($search) {
                            $q->where('name', 'like', "%$search%");
                        });
                    })
                    ->with(['user', 'payment', 'customer'])
                    ->latest('date')
                    ->paginate(10);

                return view('transactions.index', [
                    'transactions' => $transactions,
                    'products' => $products,
                    'search' => $search,
                ]);
            }

            abort(403);
        }

        // CUSTOMER
        if (Auth::guard('customer')->check()) {
            $customerId = Auth::guard('customer')->id();
            $transactions = Transaction::where('customer_id', $customerId)
                ->when($search, function ($query) use ($search) {
                    $query->whereHas('customer', function ($q) use ($search) {
                        $q->where('customer_name', 'like', "%$search%");
                    });
                })
                ->with(['user', 'payment', 'customer'])
                ->latest('date')
                ->paginate(10);

            return view('transactions.index', [
                'transactions' => $transactions,
                'products' => $products,
                'search' => $search,
            ]);
        }

        abort(403);
    }

    public function salesHistory()
    {
        $user = Auth::guard('web')->user();

        return redirect()->route('sales.summary', ['user' => $user]);
    }

    public function purchaseHistory()
    {
        $customer = Auth::guard('customer')->user();

        $transactions = Transaction::with(['payment', 'details.product'])
            ->where('customer_id', $customer->customer_id)
            ->orderByDesc('date')
            ->get();

        return view('customer.purchase.history', ['transactions' => $transactions]);
    }

    public function purchaseDetail($transaction_id)
    {
        $customer = Auth::guard('customer')->user();

        $transaction = Transaction::with(['details.product', 'payment'])
            ->where('customer_id', $customer->customer_id)
            ->where('transaction_id', $transaction_id)
            ->firstOrFail();

        return view('customer.purchase.detail', ['transaction' => $transaction]);
    }


    public function exportTransactionPdf($transactionId)
    {
        // Cari transaksi berdasarkan ID
        $transaction = Transaction::with(['details.product', 'payment', 'user', 'customer'])
            ->where('transaction_id', $transactionId)
            ->firstOrFail(); // Jika tidak ditemukan, akan menghasilkan error 404

        // Kirim data transaksi ke view untuk kemudian dicetak menjadi PDF
        $pdf = Pdf::loadView('transactions.receipt', ['transaction' => $transaction]);

        // Download PDF
        return $pdf->download('struk_transaksi_' . $transactionId . '.pdf');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'payment_id' => 'required|exists:payments,payment_id',
                'products' => 'required|array|min:1',
                'products.*.product_code' => 'required|exists:products,product_code',
                'products.*.amount' => 'required|integer|min:1',
                'products.*.unit_price' => 'required|numeric|min:0',
            ]);

            $transaction = Transaction::create([
                'customer_id' => auth()->guard('customer')->id(),
                'payment_id' => $request->payment_id,
                'user_id' => auth()->id(),
                'date' => now(),
                'total' => $request->total,
                'transaction_status' => 'Selesai',
            ]);

            foreach ($request->products as $item) {
                $produk = Product::where('product_code', $item['product_code'])->first();

                if (!$produk) {
                    throw new \Exception("Produk tidak ditemukan: " . $item['product_code']);
                }

                if ($produk->product_stock < $item['amount']) {
                    throw new \Exception("Stok barang tidak mencukupi untuk: " . $produk->product_name);
                }

                // Kurangi stok
                $produk->product_stock -= $item['amount'];
                $produk->save();

                // Simpan detail transaksi
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_code' => $item['product_code'],
                    'amount' => $item['amount'],
                    'unit_price' => $item['unit_price'],
                    'sub_total' => $item['amount'] * $item['unit_price'],
                ]);
            }

            DB::commit();
            return redirect()->route('customer.payments.history')->with('success', 'Transaksi berhasil');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $transaction = Transaction::with(['details.product', 'customer', 'user', 'payment'])->findOrFail($id);

        return view('transactions.show', [
            'transaction' => $transaction,
        ]);
    }

    public function transactionReceipt($transaction_id)
    {
        $customer = Auth::guard('customer')->user();

        $transaction = Transaction::with(['details.product', 'payment'])
            ->where('customer_id', $customer->customer_id)
            ->where('transaction_id', $transaction_id)
            ->firstOrFail();

        return view('customer.purchase.receipt', ['transaction' => $transaction]);
    }

    public function salesSummary()
    {
        $user = Auth::guard('web')->user();

        if ($user->role === 'Admin' || $user->role === 'Owner') {
            // Ambil user yang pernah melakukan transaksi
            $users = User::whereHas('transaction')->get();

            // Ambil customer yang pernah melakukan transaksi
            $customers = Customer::whereHas('transaction')->get();

            return view('sales.summary', compact('users', 'customers'));
        }

        abort(403);
    }

    public function salesByUser($userId)
    {
        $transactions = Transaction::with(['customer', 'details.product', 'payment'])
            ->where('user_id', $userId)
            ->orderByDesc('date')
            ->get();

        return view('sales.transactions', compact('transactions'));
    }

    public function salesByCustomer($customerId)
    {
        $transactions = Transaction::with(['user', 'details.product', 'payment'])
            ->where('customer_id', $customerId)
            ->orderByDesc('date')
            ->get();

        return view('sales.transactions', compact('transactions'));
    }
}
