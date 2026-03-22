@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ __('My Wallet') }}</h1>
            <p class="text-gray-600">{{ __('Manage your reward points') }}</p>
        </div>

        <!-- Wallet Summary -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg shadow-lg p-8 mb-8 text-white">
            <div class="grid grid-cols-3 gap-8">
                <div>
                    <p class="text-indigo-100 text-sm font-medium mb-2">Total Balance</p>
                    <p class="text-5xl font-bold">{{ $wallet->balance }}</p>
                    <p class="text-indigo-100 text-sm mt-2">Reward Points</p>
                </div>
                <div>
                    <p class="text-indigo-100 text-sm font-medium mb-2">Already Claimed</p>
                    <p class="text-5xl font-bold">{{ $wallet->claimed }}</p>
                    <p class="text-indigo-100 text-sm mt-2">Claimed Points</p>
                </div>
                <div>
                    <p class="text-indigo-100 text-sm font-medium mb-2">Available to Claim</p>
                    <p class="text-5xl font-bold">{{ $wallet->getAvailableBalance() }}</p>
                    <p class="text-indigo-100 text-sm mt-2">Available Points</p>
                </div>
            </div>
        </div>

        <!-- Quick Claim -->
        @if($wallet->getAvailableBalance() > 0)
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">{{ __('Claim Rewards') }}</h2>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                <p class="text-blue-800">You have <strong>{{ $wallet->getAvailableBalance() }}</strong> points available to claim.</p>
            </div>
            <div class="flex gap-2">
                @foreach([10, 20, 50] as $amount)
                    @if($amount <= $wallet->getAvailableBalance())
                    <button onclick="claimAmount({{ $amount }})" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                        Claim {{ $amount }}
                    </button>
                    @endif
                @endforeach
                <button type="button" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50" onclick="document.getElementById('customClaimModal').classList.remove('hidden')">
                    Custom Amount
                </button>
            </div>
        </div>
        @endif

        <!-- Transaction History -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-2xl font-bold text-gray-900">{{ __('Transaction History') }}</h2>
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
                <p class="text-gray-500">{{ __('No transactions yet') }}</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Custom Claim Modal -->
<div id="customClaimModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Claim Custom Amount</h3>
        <input type="number" id="customAmount" max="{{ $wallet->getAvailableBalance() }}" 
               placeholder="Enter amount" class="w-full px-4 py-2 border border-gray-300 rounded-lg mb-4">
        <div class="flex gap-2">
            <button onclick="claimAmount(document.getElementById('customAmount').value)" class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                Claim
            </button>
            <button onclick="document.getElementById('customClaimModal').classList.add('hidden')" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                Cancel
            </button>
        </div>
    </div>
</div>

<script>
function claimAmount(amount) {
    if (!amount || amount <= 0) {
        alert('Please enter a valid amount');
        return;
    }

    if (amount > {{ $wallet->getAvailableBalance() }}) {
        alert('Insufficient balance');
        return;
    }

    fetch('{{ route("rewards.claim") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ points: parseInt(amount) }),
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
