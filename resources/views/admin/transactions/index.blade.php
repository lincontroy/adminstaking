@extends('layouts.admin')

@section('title', 'Transactions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Transactions</h1>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>TXID</th>
                        <th>User</th>
                        <th>Type</th>
                        <th>Coin</th>
                        <th>Amount</th>
                        <th>Fee</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->id }}</td>
                        <td><code>{{ substr($transaction->txid, 0, 8) }}...</code></td>
                        <td>{{ $transaction->user->name }}</td>
                        <td>
                            <i class="bi {{ $transaction->type_icon }}"></i>
                            {{ ucfirst($transaction->type) }}
                        </td>
                        <td>
                            <span class="badge bg-{{ $transaction->coin_color }}">
                                {{ $transaction->coin_type }}
                            </span>
                        </td>
                        <td>{{ number_format($transaction->amount, 4) }}</td>
                        <td>{{ number_format($transaction->fee, 4) }}</td>
                        <td>
                            <span class="badge bg-{{ $transaction->status_badge }}">
                                {{ $transaction->status }}
                            </span>
                        </td>
                        <td>{{ $transaction->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.transactions.show', $transaction) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection