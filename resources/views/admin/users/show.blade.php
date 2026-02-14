@extends('layouts.admin')

@section('title', 'User Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>User: {{ $user->name }}</h1>
    <div>
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('admin.users') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5>User Information</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>ID:</th>
                        <td>{{ $user->id }}</td>
                    </tr>
                    <tr>
                        <th>Name:</th>
                        <td>{{ $user->name }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th>Wallet Address:</th>
                        <td><code>{{ $user->wallet_address ?? 'N/A' }}</code></td>
                    </tr>
                    <tr>
                        <th>2FA:</th>
                        <td>
                            @if($user->two_factor_enabled)
                                <span class="badge bg-success">Enabled</span>
                            @else
                                <span class="badge bg-secondary">Disabled</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Joined:</th>
                        <td>{{ $user->created_at->format('Y-m-d H:i:s') }}</td>
                    </tr>
                    <tr>
                        <th>Email Verified:</th>
                        <td>
                            @if($user->email_verified_at)
                                <span class="badge bg-success">Verified</span>
                            @else
                                <span class="badge bg-warning">Not Verified</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h5>Statistics</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>Total Staked:</th>
                        <td>{{ number_format($totalStaked, 4) }}</td>
                    </tr>
                    <tr>
                        <th>Total Earned:</th>
                        <td>{{ number_format($totalEarned, 4) }}</td>
                    </tr>
                    <tr>
                        <th>Active Stakes:</th>
                        <td>{{ $user->stakingRecords()->where('status', 'active')->count() }}</td>
                    </tr>
                    <tr>
                        <th>Total Transactions:</th>
                        <td>{{ $user->transactions->count() }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-8 mb-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Wallets</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Coin</th>
                                <th>Address</th>
                                <th>Balance</th>
                                <th>Staking Balance</th>
                                <th>Available</th>
                                <th>Total Earned</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->wallets as $wallet)
                            <tr>
                                <td>
                                    <span class="badge bg-{{ $wallet->coin_color }}">
                                        {{ $wallet->coin_type }}
                                    </span>
                                </td>
                                <td><code>{{ substr($wallet->address ?? 'N/A', 0, 10) }}...</code></td>
                                <td>{{ number_format($wallet->balance, 4) }}</td>
                                <td>{{ number_format($wallet->staking_balance, 4) }}</td>
                                <td>{{ number_format($wallet->available_balance, 4) }}</td>
                                <td>{{ number_format($wallet->total_earned, 4) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5>Recent Staking Records</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Pool</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->stakingRecords->take(5) as $record)
                            <tr>
                                <td>{{ $record->stakingPool->name }}</td>
                                <td>{{ number_format($record->amount, 4) }}</td>
                                <td>
                                    <span class="badge bg-{{ $record->status == 'active' ? 'success' : ($record->status == 'completed' ? 'info' : 'secondary') }}">
                                        {{ $record->status }}
                                    </span>
                                </td>
                                <td>{{ $record->start_date->format('Y-m-d') }}</td>
                                <td>{{ $record->end_date->format('Y-m-d') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5>Recent Transactions</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>TXID</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->transactions->take(5) as $transaction)
                            <tr>
                                <td><code>{{ substr($transaction->txid, 0, 8) }}...</code></td>
                                <td>
                                    <i class="bi {{ $transaction->type_icon }}"></i>
                                    {{ ucfirst($transaction->type) }}
                                </td>
                                <td>{{ number_format($transaction->amount, 4) }}</td>
                                <td>
                                    <span class="badge bg-{{ $transaction->status_badge }}">
                                        {{ $transaction->status }}
                                    </span>
                                </td>
                                <td>{{ $transaction->created_at->format('Y-m-d') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection