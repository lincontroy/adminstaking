@extends('layouts.admin')

@section('title', 'Edit Staking Pool')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Edit Staking Pool: {{ $stakingPool->name }}</h1>
    <a href="{{ route('admin.staking-pools') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.staking-pools.update', $stakingPool) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Pool Name</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           id="name" name="name" value="{{ old('name', $stakingPool->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="coin_type" class="form-label">Coin Type</label>
                    <select class="form-control @error('coin_type') is-invalid @enderror" 
                            id="coin_type" name="coin_type" required>
                        <option value="">Select Coin</option>
                        <option value="HIVE" {{ old('coin_type', $stakingPool->coin_type) == 'HIVE' ? 'selected' : '' }}>HIVE</option>
                        <option value="STEEM" {{ old('coin_type', $stakingPool->coin_type) == 'STEEM' ? 'selected' : '' }}>STEEM</option>
                        <option value="BTC" {{ old('coin_type', $stakingPool->coin_type) == 'BTC' ? 'selected' : '' }}>BTC</option>
                        <option value="ETH" {{ old('coin_type', $stakingPool->coin_type) == 'ETH' ? 'selected' : '' }}>ETH</option>
                        <option value="BNB" {{ old('coin_type', $stakingPool->coin_type) == 'BNB' ? 'selected' : '' }}>BNB</option>
                        <option value="SOL" {{ old('coin_type', $stakingPool->coin_type) == 'SOL' ? 'selected' : '' }}>SOL</option>
                        <option value="ADA" {{ old('coin_type', $stakingPool->coin_type) == 'ADA' ? 'selected' : '' }}>ADA</option>
                    </select>
                    @error('coin_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="coin_icon" class="form-label">Coin Icon (optional)</label>
                    <input type="text" class="form-control @error('coin_icon') is-invalid @enderror" 
                           id="coin_icon" name="coin_icon" value="{{ old('coin_icon', $stakingPool->coin_icon) }}">
                    @error('coin_icon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="apy" class="form-label">APY (%)</label>
                    <input type="number" step="0.01" class="form-control @error('apy') is-invalid @enderror" 
                           id="apy" name="apy" value="{{ old('apy', $stakingPool->apy) }}" required>
                    @error('apy')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="duration_minutes" class="form-label">Duration (minutes)</label>
                    <input type="number" class="form-control @error('duration_minutes') is-invalid @enderror" 
                           id="duration_minutes" name="duration_minutes" value="{{ old('duration_minutes', $stakingPool->duration_minutes) }}" required>
                    @error('duration_minutes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="min_stake" class="form-label">Minimum Stake</label>
                    <input type="number" step="0.00000001" class="form-control @error('min_stake') is-invalid @enderror" 
                           id="min_stake" name="min_stake" value="{{ old('min_stake', $stakingPool->min_stake) }}" required>
                    @error('min_stake')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="max_stake" class="form-label">Maximum Stake</label>
                    <input type="number" step="0.00000001" class="form-control @error('max_stake') is-invalid @enderror" 
                           id="max_stake" name="max_stake" value="{{ old('max_stake', $stakingPool->max_stake) }}" required>
                    @error('max_stake')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="3">{{ old('description', $stakingPool->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <div class="form-check mt-4">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $stakingPool->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Pool</button>
        </form>
    </div>
</div>
@endsection