<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }
    
    public function showRegisterForm()
    {
        return view('auth.register');
    }
    
    public function login(Request $request) 
    {
        $credentials = $request->only('username', 'password');

        if (Auth::guard('customer')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('customer.dashboard');
        }

        return back()->withErrors(['username' => 'Invalid username or password.']);
    }

    public function register(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'password' => 'required|string|max:255',
            'address' => 'required|string|max:1048',
        ]);

        Customer::create([
            'customer_name' => $request->customer_name,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'address' => $request->address,
        ]);

        return redirect()->route('login')->with('success', 'Registration successful, please login.');
    }

    public function addToTempCart(Request $request, $product_code)
{
    $product = Product::where('product_code', $product_code)->first();
    $amount = $request->input('amount', 1);

    $cart = session()->get('tempCart', []);

    if (isset($cart[$product_code])) {
        $cart[$product_code]['amount'] += $amount;
    } else {
        $cart[$product_code] = [
            'product_code' => $product_code,
            'product_name' => $product->product_name,
            'product_price' => $product->product_price,
            'amount' => $amount,
        ];
    }

    session(['tempCart' => $cart]);

    return redirect()->route('marketplace.temp.checkout')->with('success', 'Barang ditambahkan!');
}

public function tempCheckout()
{
    $tempCart = session('temp_cart', []);
    $payments = Payment::all();
    return view('transactions.temp-checkout', [
        'cart' => $tempCart,
        'payments' => $payments,
    ]);
}

public function showTempCheckout()
{
    $cart = session()->get('tempCart', []);
    $payments = Payment::all();

    return view('transactions.temp-checkout', [
        'cart' => $cart,
        'payments' => $payments,
    ]);
}

public function removeFromTempCart($product_code)
{
    $cart = session()->get('tempCart', []);

    if (isset($cart[$product_code])) {
        unset($cart[$product_code]);
        session()->put('tempCart', $cart);
    }

    return redirect()->back()->with('success', 'Produk berhasil dihapus dari daftar!');
}

public function processTempCheckout(Request $request)
{
    $request->validate([
        'payment_id' => 'required|exists:payments,payment_id',
    ]);

    $cart = session('tempCart', []);
    if (empty($cart)) {
        return back()->with('error', 'Tidak ada barang dalam transaksi.');
    }

    DB::beginTransaction();
    try {
        $customerId = Auth::guard('customer')->id();
        $userId = Auth::guard('web')->check() ? Auth::guard('web')->id() : null;

        $sub_total = 0;
        foreach ($cart as $item) {
            $sub_total += $item['product_price'] * $item['amount'];
        }

        $pajak = $sub_total * 0.1;
        $total = $sub_total + $pajak;

        $transaction = Transaction::create([
            'customer_id' => $customerId,
            'user_id' => $userId,
            'payment_id' => $request->payment_id,
            'date' => now(),
            'total' => $total,
            'transaction_status' => 'Selesai'
        ]);

        foreach ($cart as $item) {
            $subtotal = $item['product_price'] * $item['amount']; // ✅ hitung manual

            TransactionDetail::create([
                'product_code' => $item['product_code'],
                'transaction_id' => $transaction->transaction_id,
                'amount' => $item['amount'],
                'unit_price' => $item['product_price'],
                'sub_total' => $subtotal, // ✅ gunakan hasil hitungan tadi
            ]);

            Product::where('product_code', $item['product_code'])
                ->decrement('product_stock', $item['amount']);
        }

        DB::commit();
        session()->forget('tempCart'); // ✅ pastikan 'tempCart', bukan 'temp_cart'

        // Setelah transaksi selesai
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();

            if ($user->role === 'Owner') {
                return redirect()->route('owner.transactions.salesHistory')->with('success', 'Transaksi berhasil!');
            } elseif ($user->role === 'Admin') {
                return redirect()->route('transactions.salesHistory')->with('success', 'Transaksi berhasil!');
            }
        }

        if (Auth::guard('customer')->check()) {
            return redirect()->route('customer.purchase.history')->with('success', 'Transaksi berhasil!');
        }
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Gagal transaksi: ' . $e->getMessage());
    }
}

    public function index()
    {
        $customer = Auth::guard('customer')->user();
        return view('customer.dashboard', ['customer' => $customer]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        //
    }
}
