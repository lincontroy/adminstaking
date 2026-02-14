@extends('layouts.admin')

@section('title', 'Staking Pools')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Staking Pools</h1>
    <a href="{{ route('admin.staking-pools.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Create New Pool
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Coin Type</th>
                        <th>APY</th>
                        <th>Duration</th>
                        <th>Min Stake</th>
                        <th>Max Stake</th>
                        <th>Total Staked</th>
                        <th>Stakers</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stakingPools as $pool)
                    <tr>
                        <td>{{ $pool->id }}</td>
                        <td>{{ $pool->name }}</td>
                        <td>
                            <span class="badge bg-{{ $pool->coin_color }}">
                                {{ $pool->coin_type }}
                            </span>
                        </td>
                        <td>{{ $pool->apy }}%</td>
                        <td>{{ $pool->duration_text }}</td>
                        <td>{{ number_format($pool->min_stake, 4) }}</td>
                        <td>{{ number_format($pool->max_stake, 4) }}</td>
                        <td>{{ number_format($pool->total_staked, 4) }}</td>
                        <td>{{ $pool->staking_records_count }}</td>
                        <td>
                            @if($pool->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.staking-pools.edit', $pool) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.staking-pools.delete', $pool) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection