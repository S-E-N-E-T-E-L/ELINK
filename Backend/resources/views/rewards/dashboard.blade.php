@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ __('Reward Dashboard') }}</h1>
            <p class="text-gray-600">{{ __('Manage your rewards and wallet') }}</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <!-- Total Earned -->
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">{{ __('Total Earned') }}</p>
                <p class="text-4xl font-bold text-indigo-600 mt-2">{{ $stats['total_earned'] }}</p>
                <p class="text-xs text-gray-500 mt-2">Points</p>
            </div>

            <!-- Claimed -->
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">{{ __('Claimed') }}</p>
                <p class="text-4xl font-bold text-green-600 mt-2">{{ $stats['claimed'] }}</p>
                <p class="text-xs text-gray-500 mt-2">Points</p>
            </div>

            <!-- Available -->
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">{{ __('Available') }}</p>
                <p class="text-4xl font-bold text-blue-600 mt-2">{{ $stats['available'] }}</p>
                <p class="text-xs text-gray-500 mt-2">Points</p>
            </div>

            <!-- Pending -->
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">{{ __('Pending') }}</p>
                <p class="text-4xl font-bold text-yellow-600 mt-2">{{ $stats['pending_rewards'] }}</p>
                <p class="text-xs text-gray-500 mt-2">Points</p>
            </div>
        </div>

        <!-- Claim Rewards Section -->
        @if($stats['available'] > 0)
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">{{ __('Claim Your Rewards') }}</h2>
            <div class="flex gap-4 items-end">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __('Amount to Claim') }}
                    </label>
                    <input type="number" id="claimAmount" max="{{ $stats['available'] }}" 
                           value="{{ min(10, $stats['available']) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <button onclick="claimRewards()" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    {{ __('Claim Points') }}
                </button>
            </div>
        </div>
        @endif

        <!-- Reward History -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-2xl font-bold text-gray-900">{{ __('Reward History') }}</h2>
            </div>
            
            @if(count($history) > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Type</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Points</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Reason</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($history as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $item['type'] }}</td>
                            <td class="px-6 py-4 text-sm font-bold text-indigo-600">+{{ $item['points'] }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-3 py-1 rounded-full text-sm font-medium
                                    @if($item['status'] === '✅ Approved') bg-green-100 text-green-800
                                    @elseif($item['status'] === '⏳ Pending') bg-yellow-100 text-yellow-800
                                    @elseif($item['status'] === '✓ Claimed') bg-blue-100 text-blue-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ $item['status'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $item['reason'] }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $item['date'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="px-6 py-12 text-center">
                <p class="text-gray-500">{{ __('No rewards yet. Start referring friends to earn rewards!') }}</p>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function claimRewards() {
    const amount = document.getElementById('claimAmount').value;
    
    if (!amount || amount <= 0) {
        alert('Please enter a valid amount');
        return;
    }

    fetch('{{ route("rewards.claim") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ points: amount }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}
</script>
@endsection
