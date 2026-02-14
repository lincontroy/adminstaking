@extends('layouts.admin')

@section('title', 'Staking Records')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Staking Records</h1>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Pool</th>
                        <th>Amount</th>
                        <th>Expected Reward</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Reward Claimed</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stakingRecords as $record)
                    <tr>
                        <td>{{ $record->id }}</td>
                        <td>{{ $record->user->name }}</td>
                        <td>{{ $record->stakingPool->name }}</td>
                        <td>{{ number_format($record->amount, 4) }}</td>
                        <td>{{ number_format($record->expected_reward, 4) }}</td>
                        <td>{{ $record->start_date->format('Y-m-d H:i') }}</td>
                        <td>{{ $record->end_date->format('Y-m-d H:i') }}</td>
                        <td>
                            <span class="badge bg-{{ $record->status == 'active' ? 'success' : ($record->status == 'completed' ? 'info' : 'secondary') }}">
                                {{ $record->status }}
                            </span>
                        </td>
                        <td>
                            @if($record->reward_claimed)
                                <span class="badge bg-success">Yes</span>
                            @else
                                <span class="badge bg-warning">No</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.staking-records.show', $record) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form action="{{ route('admin.staking-records.delete', $record) }}" method="POST" class="d-inline">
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
        
        <div class="mt-4">
            {{ $stakingRecords->links() }}
        </div>
    </div>
</div>
@endsection