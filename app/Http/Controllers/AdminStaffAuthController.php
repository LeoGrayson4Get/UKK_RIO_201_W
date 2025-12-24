<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminStaffAuthController extends Controller
{

    public function adminIndex()
    {
        $user = Auth::user(); // untuk role admin atau owner

        // Kalau kamu juga pakai guard untuk customer, sesuaikan di bawah:
        $customer = Auth::guard('customer')->user(); // untuk role customer

        // Ambil transaksi sesuai user login
        if ($user) {
            // Admin: bisa lihat semua
            $recentTransactions = $user->role === 'admin'
                ? Transaction::latest()->take(5)->get()
                : Transaction::where('user_id', $user->id)->latest()->take(5)->get();
        } elseif ($customer) {
            // Customer: hanya lihat transaksi dirinya
            $recentTransactions = Transaction::where('customer_id', $customer->id)->latest()->take(5)->get();
        } else {
            $recentTransactions = collect(); // kosongkan jika tidak login
        }

        return view('admin.dashboard', [
            'recentTransactions' => $recentTransactions,
            'totalProducts' => Product::count(),
            'totalTransactions' => Transaction::count(),
            'totalCustomers' => Customer::count(),
            'lowStockProducts' => Product::where('product_stock', '<=', 5)->get(),
        ]);
    }

    public function ownerIndex()
    {
        $ownerId = Auth::id(); // id user yang login (owner)

        $totalProducts = Product::count();
        $ownerTransactions = Transaction::where('user_id', $ownerId)->latest()->get();

        return view('owner.dashboard', [
            'totalProducts' => $totalProducts,
            'ownerTransactions' => $ownerTransactions,
        ]);
    }

    public function customerIndex()
    {
        return view('customer.dashboard');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('username', 'password');

        if (Auth::guard('web')->attempt($credentials)) {
            $user = Auth::guard('web')->user();

            if ($user->role === 'Admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'Owner') {
                return redirect()->route('owner.dashboard');
            }

            return abort(403);
        }

        return back()->withErrors(['username' => 'Invalid username or password.']);
    }
}
