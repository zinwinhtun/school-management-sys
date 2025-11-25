<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ClassTypeController;
use App\Http\Controllers\DashboardController;

Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('auth.login');
    });
});

Route::get('/dashboard', function () {
    return view('Pages.dashboard');
})->middleware(['auth', 'verified', 'staff'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile/show', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //User Management
    Route::resource('users', UserController::class)->middleware('staff');

    //Class 
    Route::prefix('classes')->group(function () {
        Route::get('/', [ClassTypeController::class, 'index'])->name('class.index');
        Route::get('/create', [ClassTypeController::class, 'create'])->name('class.create');
        Route::post('/store', [ClassTypeController::class, 'store'])->name('class.store');
        Route::get('/edit/{id}', [ClassTypeController::class, 'edit'])->name('class.edit');
        Route::post('/update/{id}', [ClassTypeController::class, 'update'])->name('class.update');
        Route::get('/delete/{id}', [ClassTypeController::class, 'destroy'])->name('class.destroy');
    });

    //Students Management 
    Route::prefix('students')->group(function () {
        Route::get('/', [StudentController::class, 'index'])->name('student.index');
        Route::get('/create', [StudentController::class, 'create'])->name('student.create');
        Route::post('/store', [StudentController::class, 'store'])->name('student.store');
        Route::get('/edit/{id}', [StudentController::class, 'edit'])->name('student.edit');
        Route::put('/update/{id}', [StudentController::class, 'update'])->name('student.update');
        Route::delete('/delete/{id}', [StudentController::class, 'destroy'])->name('student.destroy')->middleware('staff');
    });

    //Book 
    Route::prefix('books')->group(function () {
        Route::get('', [BookController::class, 'index'])->name('books.index');
        Route::post('/', [BookController::class, 'store'])->name('books.store')->middleware('staff');
        Route::get('/{id}/edit', [BookController::class, 'edit'])->name('books.edit');
        Route::put('/{id}', [BookController::class, 'update'])->name('books.update');
        Route::delete('/{id}', [BookController::class, 'destroy'])->name('books.destroy');
        Route::get('/sell', [BookController::class, 'sellForm'])->name('books.sellForm');
        Route::post('/add-to-session', [BookController::class, 'addToSession'])->name('books.addToSession');
        Route::post('/sell', [BookController::class, 'sell'])->name('books.sell');
        Route::get('/sell/print', [BookController::class, 'printSellInvoice'])->name('books.print');
        Route::post('/sell/clear', [BookController::class, 'clearCart'])->name('books.clearCart');
        Route::get('/sell/remove/{index}', [BookController::class, 'removeFromSession'])->name('books.removeFromSession');
        Route::get('/sell-history', [BookController::class, 'sellHistory'])->name('books.sellHistory');
    });

    //Expense
    Route::resource('expenses', ExpenseController::class)->middleware('staff');

    //Fee Collection
    Route::prefix('fees')->group(function () {
        Route::get('/', [FeeController::class, 'index'])->name('fees.index');
        Route::get('/collect', [FeeController::class, 'collectCreate'])->name('collect.create');
        Route::post('/collect/store', [FeeController::class, 'collectStore'])->name('collect.store');
        Route::get('/{id}/voucher', [FeeController::class, 'voucher'])->name('fees.voucher');
        Route::get('/{id}', [FeeController::class, 'detail'])->name('fees.detail');
        Route::get('/{id}/collect', [FeeController::class, 'collect'])->name('fees.collect');
        Route::post('/{id}/collect/store', [FeeController::class, 'addCollect'])->name('fees.collect.store');
        Route::get('/{id}/refund', [FeeController::class, 'refund'])->name('refund.create');
        Route::post('/{id}/refund', [FeeController::class, 'addRefund'])->name('refund.store');
    });

    //Report
    Route::prefix('reports')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('reports.index')->middleware('staff');

        // Cashbook
        Route::get('/cashbook', [ReportController::class, 'cashbook'])->name('reports.cashbook');
        Route::get('/cashbook/export/{type?}', [ReportController::class, 'exportCashbook'])->name('reports.cashbook.export');

        // Income
        Route::get('/income', [ReportController::class, 'income'])->name('reports.income');
        Route::get('/income/export/{type?}', [ReportController::class, 'exportIncome'])->name('reports.income.export');

        // Trial Balance
        Route::get('/trial-balance', [ReportController::class, 'trial'])->name('reports.trial');
        Route::get('/trial-balance/export/{type?}', [ReportController::class, 'exportTrial'])->name('reports.trial.export');
    });


    //Dashboard
    Route::prefix('dashboard')->middleware('staff')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard')->middleware('staff');
        Route::get('/fee-chart', [DashboardController::class, 'feeChart'])->name('dashboard.fee.chart');
        Route::get('/class-chart', [DashboardController::class, 'classChart'])->name('dashboard.class.chart');
    });
});


require __DIR__ . '/auth.php';
