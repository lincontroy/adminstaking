@extends('layouts.admin')

@section('title', 'Edit Wallet')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Edit Wallet #{{ $wallet->id }} ({{ $wallet->user->name }} - {{ $wallet->coin_type }})</h1>
    <a href="{{ route('admin.wallets') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.wallets.update', $wallet) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="balance" class="form-label">Balance</label>
                    <input type="number" step="0.00000001" class="form-control @error('balance') is-invalid @enderror" 
                           id="balance" name="balance" value="{{ old('balance', $wallet->balance) }}" required>
                    @error('balance')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="staking_balance" class="form-label">Staking Balance</label>
                    <input type="number" step="0.00000001" class="form-control @error('staking_balance') is-invalid @enderror" 
                           id="staking_balance" name="staking_balance" value="{{ old('staking_balance', $wallet->staking_balance) }}" required>
                    @error('staking_balance')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="available_balance" class="form-label">Available Balance</label>
                    <input type="number" step="0.00000001" class="form-control @error('available_balance') is-invalid @enderror" 
                           id="available_balance" name="available_balance" value="{{ old('available_balance', $wallet->available_balance) }}" required>
                    @error('available_balance')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="total_earned" class="form-label">Total Earned</label>
                    <input type="number" step="0.00000001" class="form-control @error('total_earned') is-invalid @enderror" 
                           id="total_earned" name="total_earned" value="{{ old('total_earned', $wallet->total_earned) }}" required>
                    @error('total_earned')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Wallet</button>
        </form>
    </div>
</div>
@endsection