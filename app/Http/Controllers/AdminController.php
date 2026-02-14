<?php

namespace App\Http\Controllers;

use App\Models\StakingPool;
use App\Models\StakingRecord;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // ==================== DASHBOARD ====================
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalStakingPools = StakingPool::count();
        $totalStaked = StakingPool::sum('total_staked');
        $totalTransactions = Transaction::count();
        
        $recentUsers = User::latest()->take(5)->get();
        $recentStakingRecords = StakingRecord::with(['user', 'stakingPool'])->latest()->take(5)->get();
        
        return view('admin.dashboard', compact(
            'totalUsers', 
            'totalStakingPools', 
            'totalStaked', 
            'totalTransactions',
            'recentUsers',
            'recentStakingRecords'
        ));
    }

    // ==================== STAKING POOLS ====================
    public function stakingPools()
    {
        $stakingPools = StakingPool::withCount('stakingRecords')->get();
        return view('admin.staking-pools.index', compact('stakingPools'));
    }

    public function createStakingPool()
    {
        return view('admin.staking-pools.create');
    }

    public function storeStakingPool(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'coin_icon' => 'nullable|string|max:255',
            'coin_type' => 'required|string|max:50',
            'apy' => 'required|numeric|min:0|max:1000',
            'duration_minutes' => 'required|integer|min:1',
            'min_stake' => 'required|numeric|min:0',
            'max_stake' => 'required|numeric|min:0|gt:min_stake',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
        ]);

        StakingPool::create($validated);

        return redirect()->route('admin.staking-pools')
            ->with('success', 'Staking pool created successfully.');
    }

    public function editStakingPool(StakingPool $stakingPool)
    {
        return view('admin.staking-pools.edit', compact('stakingPool'));
    }

    public function updateStakingPool(Request $request, StakingPool $stakingPool)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'coin_icon' => 'nullable|string|max:255',
            'coin_type' => 'required|string|max:50',
            'apy' => 'required|numeric|min:0|max:1000',
            'duration_minutes' => 'required|integer|min:1',
            'min_stake' => 'required|numeric|min:0',
            'max_stake' => 'required|numeric|min:0|gt:min_stake',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
        ]);

        $stakingPool->update($validated);

        return redirect()->route('admin.staking-pools')
            ->with('success', 'Staking pool updated successfully.');
    }

    public function deleteStakingPool(StakingPool $stakingPool)
    {
        $stakingPool->delete();
        
        return redirect()->route('admin.staking-pools')
            ->with('success', 'Staking pool deleted successfully.');
    }

    // ==================== STAKING RECORDS ====================
    public function stakingRecords()
    {
        $stakingRecords = StakingRecord::with(['user', 'stakingPool'])->latest()->paginate(15);
        return view('admin.staking-records.index', compact('stakingRecords'));
    }

    public function showStakingRecord(StakingRecord $stakingRecord)
    {
        $stakingRecord->load(['user', 'stakingPool']);
        return view('admin.staking-records.show', compact('stakingRecord'));
    }

    public function updateStakingRecordStatus(Request $request, StakingRecord $stakingRecord)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,completed,cancelled',
            'reward_claimed' => 'boolean',
        ]);

        $stakingRecord->update($validated);

        return redirect()->back()->with('success', 'Staking record updated successfully.');
    }

    public function deleteStakingRecord(StakingRecord $stakingRecord)
    {
        $stakingRecord->delete();
        
        return redirect()->route('admin.staking-records')
            ->with('success', 'Staking record deleted successfully.');
    }

    // ==================== TRANSACTIONS ====================
    public function transactions()
    {
        $transactions = Transaction::with('user')->latest()->paginate(15);
        return view('admin.transactions.index', compact('transactions'));
    }

    public function showTransaction(Transaction $transaction)
    {
        $transaction->load('user');
        return view('admin.transactions.show', compact('transaction'));
    }

    public function updateTransactionStatus(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,completed,failed,cancelled',
        ]);

        $transaction->update($validated);

        return redirect()->back()->with('success', 'Transaction status updated successfully.');
    }

    // ==================== USERS ====================
    public function users()
    {
        $users = User::withCount(['stakingRecords', 'transactions'])->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function showUser(User $user)
    {
        $user->load(['wallets', 'stakingRecords.stakingPool', 'transactions']);
        
        $totalStaked = $user->stakingRecords()
            ->where('status', 'active')
            ->sum('amount');
            
        $totalEarned = $user->stakingRecords()
            ->sum('actual_reward');
        
        return view('admin.users.show', compact('user', 'totalStaked', 'totalEarned'));
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'two_factor_enabled' => 'boolean',
            'wallet_address' => 'nullable|string|max:255',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'User updated successfully.');
    }

    // ==================== WALLETS ====================
    public function wallets()
    {
        $wallets = Wallet::with('user')->latest()->paginate(15);
        return view('admin.wallets.index', compact('wallets'));
    }

    public function editWallet(Wallet $wallet)
    {
        $wallet->load('user');
        return view('admin.wallets.edit', compact('wallet'));
    }

    public function updateWallet(Request $request, Wallet $wallet)
    {
        $validated = $request->validate([
            'balance' => 'required|numeric|min:0',
            'staking_balance' => 'required|numeric|min:0',
            'available_balance' => 'required|numeric|min:0',
            'total_earned' => 'required|numeric|min:0',
        ]);

        $wallet->update($validated);

        return redirect()->route('admin.wallets')
            ->with('success', 'Wallet updated successfully.');
    }
}