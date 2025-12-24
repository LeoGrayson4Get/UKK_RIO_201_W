<?php

use App\Http\Controllers\AdminStaffAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MarketPlaceController;
use App\Http\Controllers\PurchaseHistoryController;
use App\Http\Controllers\PrintPDFController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleHistoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\TransactionDetailController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SaleController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->group(function () {
    Route::middleware(['role:web,admin'])->group(function () {
        Route::get('/dashboard', [AdminStaffAuthController::class, 'adminIndex'])->name('admin.dashboard');
        Route::resource('products', ProductController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('transaction_details', TransactionDetailController::class);
        Route::get('/sales-history', [TransactionController::class, 'salesHistory'])->name('transactions.salesHistory');
        Route::get('/transactions/{transactionId}/export', [TransactionController::class, 'exportTransactionPdf'])->name('transactions.exportTransactionPdf');
    });
});

Route::prefix('owner')->group(function () {
    Route::middleware(['role:web,owner'])->group(function () {
        Route::get('/dashboard', [AdminStaffAuthController::class, 'ownerIndex'])->name('owner.dashboard');
        Route::get('/sales-history', [TransactionController::class, 'salesHistory'])->name('owner.transactions.salesHistory');
        Route::get('/transactions/{id}/receipt', [TransactionController::class, 'exportPdf'])->name('owner.transactions.exportPdf');
    });
});

// routes/web.php

Route::middleware('auth:customer')->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'index'])->name('dashboard');
    Route::get('/purchase-history', [TransactionController::class, 'purchaseHistory'])->name('purchase.history');
    Route::get('/purchase-history/{transaction}', [TransactionController::class, 'purchaseDetail'])->name('purchase.detail');
    Route::get('/sale', [SaleController::class, 'index'])->name('sale');
    Route::get('/transactions/{id}/receipt', [TransactionController::class, 'transactionReceipt'])->name('transactions.exportPdf');
});

Route::get('/sales/summary', [TransactionController::class, 'salesSummary'])->name('sales.summary');
Route::get('/sales/user/{id}', [TransactionController::class, 'salesByUser'])->name('sales.byUser');
Route::get('/sales/customer/{id}', [TransactionController::class, 'salesByCustomer'])->name('sales.byCustomer');

Route::post('/marketplace/temp-add/{product_code}', [CustomerController::class, 'addToTempCart'])->name('marketplace.temp.add');
Route::get('/marketplace/temp-checkout', [CustomerController::class, 'showTempCheckout'])->name('marketplace.temp.checkout');
Route::post('/marketplace/temp-process', [CustomerController::class, 'processTempCheckout'])->name('buy.process');
Route::get('/marketplace/temp-remove/{product_code}', [CustomerController::class, 'removeFromTempCart'])->name('buy.remove');

Route::get('/transactions/{product_code}', [TransactionController::class, 'show'])->name('transactions.show');
Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
Route::post('transactions', [TransactionController::class, 'store'])->name('transactions.store');
Route::get('/marketplace/{product_code}', [MarketPlaceController::class, 'show'])->name('marketplace.show');
Route::post('/marketplace/{product_code}/buy', [MarketPlaceController::class, 'buy'])->name('marketplace.buy');
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('register', [AuthController::class, 'register']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');
Route::post('customer-logout', [AuthController::class, 'logoutCustomer'])->name('logoutCustomer');
Route::get('reports/transaction_detail', [PrintPDFController::class, 'generatePDF'])->name('sales.export.pdf');
