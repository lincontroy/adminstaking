<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Admin routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Staking Pools
    Route::get('/staking-pools', [AdminController::class, 'stakingPools'])->name('staking-pools');
    Route::get('/staking-pools/create', [AdminController::class, 'createStakingPool'])->name('staking-pools.create');
    Route::post('/staking-pools', [AdminController::class, 'storeStakingPool'])->name('staking-pools.store');
    Route::get('/staking-pools/{stakingPool}/edit', [AdminController::class, 'editStakingPool'])->name('staking-pools.edit');
    Route::put('/staking-pools/{stakingPool}', [AdminController::class, 'updateStakingPool'])->name('staking-pools.update');
    Route::delete('/staking-pools/{stakingPool}', [AdminController::class, 'deleteStakingPool'])->name('staking-pools.delete');
    
    // Staking Records
    Route::get('/staking-records', [AdminController::class, 'stakingRecords'])->name('staking-records');
    Route::get('/staking-records/{stakingRecord}', [AdminController::class, 'showStakingRecord'])->name('staking-records.show');
    Route::put('/staking-records/{stakingRecord}/status', [AdminController::class, 'updateStakingRecordStatus'])->name('staking-records.update-status');
    Route::delete('/staking-records/{stakingRecord}', [AdminController::class, 'deleteStakingRecord'])->name('staking-records.delete');
    
    // Transactions
    Route::get('/transactions', [AdminController::class, 'transactions'])->name('transactions');
    Route::get('/transactions/{transaction}', [AdminController::class, 'showTransaction'])->name('transactions.show');
    Route::put('/transactions/{transaction}/status', [AdminController::class, 'updateTransactionStatus'])->name('transactions.update-status');
    
    // Users
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/{user}', [AdminController::class, 'showUser'])->name('users.show');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    
    // Wallets
    Route::get('/wallets', [AdminController::class, 'wallets'])->name('wallets');
    Route::get('/wallets/{wallet}/edit', [AdminController::class, 'editWallet'])->name('wallets.edit');
    Route::put('/wallets/{wallet}', [AdminController::class, 'updateWallet'])->name('wallets.update');
});