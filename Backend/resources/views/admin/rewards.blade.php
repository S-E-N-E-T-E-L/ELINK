@extends('layouts.app')

@section('content')
<div class="py-12 bg-gray-900 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-4xl font-bold text-white mb-2">{{ __('Rewards Management') }}</h1>
                <p class="text-gray-400">{{ __('Review and manage reward transactions') }}</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-600">
                ← Back to Dashboard
            </a>
        </div>

        <!-- Filters -->
        <div class="bg-gray-800 rounded-lg p-4 mb-6 border border-gray-700">
            <form method="GET" action="{{ route('admin.rewards') }}" class="flex gap-4">
                <select name="status" class="px-4 py-2 bg-gray-700 text-white rounded border border-gray-600">
                    <option value="">All Statuses</option>
                    <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                    <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                    <option value="claimed" @selected(request('status') === 'claimed')>Claimed</option>
                    <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
                </select>
                <select name="type" class="px-4 py-2 bg-gray-700 text-white rounded border border-gray-600">
                    <option value="">All Types</option>
                    <option value="referral_reward" @selected(request('type') === 'referral_reward')>Referral Reward</option>
                    <option value="bonus_reward" @selected(request('type') === 'bonus_reward')>Bonus Reward</option>
                    <option value="claim_reward" @selected(request('type') === 'claim_reward')>Claim Reward</option>
                </select>
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                    {{ __('Filter') }}
                </button>
            </form>
        </div>

        <!-- Rewards Table -->
        <div class="bg-gray-800 rounded-lg shadow border border-gray-700 overflow-hidden">
            @if($rewards->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-900 border-b border-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-400">User</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-400">Type</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-400">Points</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-400">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-400">Reason</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-400">Date</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-400">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @foreach($rewards as $reward)
                        <tr class="hover:bg-gray-700">
                            <td class="px-6 py-4 text-sm text-white">
                                <a href="{{ route('admin.user-detail', $reward->user) }}" class="text-indigo-400 hover:text-indigo-300">
                                    {{ $reward->user->name }}
                                </a>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-300">{{ $reward->getTypeLabel() }}</td>
                            <td class="px-6 py-4 text-sm font-bold text-green-400">{{ $reward->points }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-3 py-1 rounded-full text-xs font-medium
                                    @if($reward->status === 'approved') bg-green-900 text-green-200
                                    @elseif($reward->status === 'pending') bg-yellow-900 text-yellow-200
                                    @elseif($reward->status === 'claimed') bg-blue-900 text-blue-200
                                    @else bg-red-900 text-red-200
                                    @endif">
                                    {{ ucfirst($reward->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-400">{{ $reward->reason }}</td>
                            <td class="px-6 py-4 text-sm text-gray-400">{{ $reward->created_at->format('M d, Y h:i A') }}</td>
                            <td class="px-6 py-4 text-sm">
                                @if($reward->status === 'pending')
                                <div class="flex gap-2">
                                    <form method="POST" action="{{ route('admin.approve-reward', $reward) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-green-400 hover:text-green-300 text-xs">Approve</button>
                                    </form>
                                    <button type="button" onclick="showRejectModal({{ $reward->id }})" class="text-red-400 hover:text-red-300 text-xs">Reject</button>
                                </div>
                                @else
                                <span class="text-gray-500">—</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-700">
                {{ $rewards->links() }}
            </div>
            @else
            <div class="px-6 py-12 text-center">
                <p class="text-gray-400">{{ __('No rewards found') }}</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
    <div class="bg-gray-800 rounded-lg p-6 w-full max-w-md border border-gray-700">
        <h3 class="text-xl font-bold text-white mb-4">Reject Reward</h3>
        <form method="POST" id="rejectForm">
            @csrf
            <textarea name="reason" placeholder="Reason for rejection..." class="w-full px-4 py-2 bg-gray-700 text-white rounded border border-gray-600 mb-4" rows="3"></textarea>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                    Reject
                </button>
                <button type="button" onclick="hideRejectModal()" class="flex-1 px-4 py-2 bg-gray-700 text-white rounded hover:bg-gray-600">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showRejectModal(rewardId) {
    document.getElementById('rejectForm').action = `/admin/rewards/${rewardId}/reject`;
    document.getElementById('rejectModal').classList.remove('hidden');
}

function hideRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
}
</script>
@endsection
