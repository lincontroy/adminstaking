@extends('layouts.admin')

@section('title', 'Wallets')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Wallets</h1>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Coin Type</th>
                        <th>Address</th>
                        <th>Balance</th>
                        <th>Staking Balance</th>
                        <th>Available</th>
                        <th>Total Earned</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($wallets as $wallet)
                    <tr>
                        <td>{{ $wallet->id }}</td>
                        <td>{{ $wallet->user->name }}</td>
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
                        <td>
                            <a href="{{ route('admin.wallets.edit', $wallet) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $wallets->links() }}
        </div>
    </div>
</div>
@endsection