@extends('layouts.admin')

@section('title', 'Staking Record Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Staking Record #{{ $stakingRecord->id }}</h1>
    <a href="{{ route('admin.staking-records') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5>Record Information</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>ID:</th>
                        <td>{{ $stakingRecord->id }}</td>
                    </tr>
                    <tr>
                        <th>Transaction Hash:</th>
                        <td><code>{{ $stakingRecord->transaction_hash ?? 'N/A' }}</code></td>
                    </tr>
                    <tr>
                        <th>Amount:</th>
                        <td>{{ number_format($stakingRecord->amount, 8) }}</td>
                    </tr>
                    <tr>
                        <th>Expected Reward:</th>
                        <td>{{ number_format($stakingRecord->expected_reward, 8) }}</td>
                    </tr>
                    <tr>
                        <th>Actual Reward:</th>
                        <td>{{ number_format($stakingRecord->actual_reward, 8) }}</td>
                    </tr>
                    <tr>
                        <th>Start Date:</th>
                        <td>{{ $stakingRecord->start_date->format('Y-m-d H:i:s') }}</td>
                    </tr>
                    <tr>
                        <th>End Date:</th>
                        <td>{{ $stakingRecord->end_date->format('Y-m-d H:i:s') }}</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <span class="badge bg-{{ $stakingRecord->status == 'active' ? 'success' : ($stakingRecord->status == 'completed' ? 'info' : 'secondary') }}">
                                {{ $stakingRecord->status }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Reward Claimed:</th>
                        <td>
                            @if($stakingRecord->reward_claimed)
                                <span class="badge bg-success">Yes</span>
                            @else
                                <span class="badge bg-warning">No</span>
                            @endif
                        </td>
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
                        <td>{{ $stakingRecord->user->name }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $stakingRecord->user->email }}</td>
                    </tr>
                    <tr>
                        <th>Wallet Address:</th>
                        <td><code>{{ $stakingRecord->user->wallet_address ?? 'N/A' }}</code></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h5>Pool Information</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>Pool Name:</th>
                        <td>{{ $stakingRecord->stakingPool->name }}</td>
                    </tr>
                    <tr>
                        <th>Coin Type:</th>
                        <td>
                            <span class="badge bg-{{ $stakingRecord->stakingPool->coin_color }}">
                                {{ $stakingRecord->stakingPool->coin_type }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>APY:</th>
                        <td>{{ $stakingRecord->stakingPool->apy }}%</td>
                    </tr>
                    <tr>
                        <th>Duration:</th>
                        <td>{{ $stakingRecord->stakingPool->duration_text }}</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h5>Update Status</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.staking-records.update-status', $stakingRecord) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-control" id="status" name="status">
                            <option value="active" {{ $stakingRecord->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="completed" {{ $stakingRecord->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $stakingRecord->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="reward_claimed" name="reward_claimed" value="1" {{ $stakingRecord->reward_claimed ? 'checked' : '' }}>
                        <label class="form-check-label" for="reward_claimed">Reward Claimed</label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection