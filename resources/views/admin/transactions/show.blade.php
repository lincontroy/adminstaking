@extends('layouts.admin')

@section('title', 'Transaction Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Transaction #{{ $transaction->id }}</h1>
    <a href="{{ route('admin.transactions') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5>Transaction Information</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>ID:</th>
                        <td>{{ $transaction->id }}</td>
                    </tr>
                    <tr>
                        <th>TXID:</th>
                        <td><code>{{ $transaction->txid }}</code></td>
                    </tr>
                    <tr>
                        <th>Type:</th>
                        <td>
                            <i class="bi {{ $transaction->type_icon }}"></i>
                            {{ ucfirst($transaction->type) }}
                        </td>
                    </tr>
                    <tr>
                        <th>Coin Type:</th>
                        <td>
                            <span class="badge bg-{{ $transaction->coin_color }}">
                                {{ $transaction->coin_type }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Amount:</th>
                        <td>{{ number_format($transaction->amount, 8) }}</td>
                    </tr>
                    <tr>
                        <th>Fee:</th>
                        <td>{{ number_format($transaction->fee, 8) }}</td>
                    </tr>
                    <tr>
                        <th>From Address:</th>
                        <td><code>{{ $transaction->from_address ?? 'N/A' }}</code></td>
                    </tr>
                    <tr>
                        <th>To Address:</th>
                        <td><code>{{ $transaction->to_address ?? 'N/A' }}</code></td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <span class="badge bg-{{ $transaction->status_badge }}">
                                {{ $transaction->status }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Description:</th>
                        <td>{{ $transaction->description ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Date:</th>
                        <td>{{ $transaction->created_at->format('Y-m-d H:i:s') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5>User Information</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>Name:</th>
                        <td>{{ $transaction->user->name }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $transaction->user->email }}</td>
                    </tr>
                </table>
            </div>
        </div>
        
        @if($transaction->metadata)
        <div class="card mt-4">
            <div class="card-header">
                <h5>Metadata</h5>
            </div>
            <div class="card-body">
                <pre class="bg-light p-3 rounded">{{ json_encode($transaction->metadata, JSON_PRETTY_PRINT) }}</pre>
            </div>
        </div>
        @endif
        
        <div class="card mt-4">
            <div class="card-header">
                <h5>Update Status</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.transactions.update-status', $transaction) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-control" id="status" name="status">
                            <option value="pending" {{ $transaction->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ $transaction->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="failed" {{ $transaction->status == 'failed' ? 'selected' : '' }}>Failed</option>
                            <option value="cancelled" {{ $transaction->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection