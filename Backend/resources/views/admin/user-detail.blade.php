@extends('layouts.app')

@section('content')
<div class="py-12 bg-gray-900 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-4xl font-bold text-white mb-2">{{ $user->name }}</h1>
                <p class="text-gray-400">{{ $user->email }}</p>
            </div>
            <a href="{{ route('admin.users') }}" class="px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-600">
                ← Back to Users
            </a>
        </div>

        <!-- User Info Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <!-- Referral Code -->
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
                <p class="text-gray-400 text-sm font-medium mb-2">Referral Code</p>
                <code class="text-lg font-bold text-indigo-400">{{ $user->referral_code }}</code>
            </div>

            <!-- Trust Score -->
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
                <p class="text-gray-400 text-sm font-medium mb-2">Trust Score</p>
                @if($user->trustScore)
                    <p class="text-3xl font-bold text-indigo-400">{{ $user->trustScore->score }}/100</p>
                    <p class="text-xs text-gray-500 mt-2">{{ $user->trustScore->getScoreLabel() }}</p>
                @else
                    <p class="text-gray-500">N/A</p>
                @endif
            </div>

            <!-- Wallet Balance -->
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
                <p class="text-gray-400 text-sm font-medium mb-2">Wallet Balance</p>
                @if($user->wallet)
                    <p class="text-3xl font-bold text-green-400">{{ $user->wallet->balance }}</p>
                    <p class="text-xs text-gray-500 mt-2">Reward Points</p>
                @else
                    <p class="text-gray-500">No wallet</p>
                @endif
            </div>

            <!-- Referrals -->
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
                <p class="text-gray-400 text-sm font-medium mb-2">Referrals</p>
                <p class="text-3xl font-bold text-blue-400">{{ $stats['valid_referrals'] }}</p>
                <p class="text-xs text-gray-500 mt-2">{{ $stats['total_referrals'] }} total</p>
            </div>
        </div>

        <!-- Flag/Unflag Button -->
        @if($user->trustScore)
        <div class="mb-8">
            @if($user->trustScore->is_flagged)
            <div class="bg-red-900 border border-red-700 rounded-lg p-4 mb-4">
                <p class="text-red-200 font-medium mb-2">🚩 User is flagged</p>
                <p class="text-red-100 text-sm mb-4">{{ $user->trustScore->flags_reason }}</p>
                <form method="POST" action="{{ route('admin.unflag-user', $user) }}" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-sm">
                        Unflag User
                    </button>
                </form>
            </div>
            @else
            <button type="button" onclick="showFlagModal()" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                Flag User
            </button>
            @endif
        </div>
        @endif

        <!-- Reward Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
                <p class="text-gray-400 text-sm font-medium">Total Earned</p>
                <p class="text-2xl font-bold text-white mt-2">{{ $stats['total_earned'] }}</p>
            </div>
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
                <p class="text-gray-400 text-sm font-medium">Claimed</p>
                <p class="text-2xl font-bold text-white mt-2">{{ $stats['claimed'] }}</p>
            </div>
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
                <p class="text-gray-400 text-sm font-medium">Available</p>
                <p class="text-2xl font-bold text-white mt-2">{{ $stats['available'] }}</p>
            </div>
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
                <p class="text-gray-400 text-sm font-medium">Pending</p>
                <p class="text-2xl font-bold text-white mt-2">{{ $stats['pending'] }}</p>
            </div>
        </div>

        <!-- Reward History -->
        <div class="bg-gray-800 rounded-lg shadow border border-gray-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-700">
                <h2 class="text-2xl font-bold text-white">{{ __('Reward History') }}</h2>
            </div>
            
            @if(count($rewardHistory) > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-900 border-b border-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-400">Type</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-400">Points</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-400">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-400">Reason</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-400">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @foreach($rewardHistory as $item)
                        <tr class="hover:bg-gray-700">
                            <td class="px-6 py-4 text-sm text-gray-300">{{ $item['type'] }}</td>
                            <td class="px-6 py-4 text-sm font-bold text-green-400">{{ $item['points'] }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-3 py-1 rounded-full text-xs font-medium
                                    @if($item['status'] === '✅ Approved') bg-green-900 text-green-200
                                    @elseif($item['status'] === '⏳ Pending') bg-yellow-900 text-yellow-200
                                    @elseif($item['status'] === '✓ Claimed') bg-blue-900 text-blue-200
                                    @else bg-red-900 text-red-200
                                    @endif">
                                    {{ $item['status'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-400">{{ $item['reason'] }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $item['date'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="px-6 py-12 text-center">
                <p class="text-gray-400">{{ __('No reward history') }}</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Flag Modal -->
<div id="flagModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
    <div class="bg-gray-800 rounded-lg p-6 w-full max-w-md border border-gray-700">
        <h3 class="text-xl font-bold text-white mb-4">Flag User</h3>
        <form method="POST" action="{{ route('admin.flag-user', $user) }}">
            @csrf
            <textarea name="reason" placeholder="Reason for flagging..." class="w-full px-4 py-2 bg-gray-700 text-white rounded border border-gray-600 mb-4" rows="3" required></textarea>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                    Flag User
                </button>
                <button type="button" onclick="document.getElementById('flagModal').classList.add('hidden')" class="flex-1 px-4 py-2 bg-gray-700 text-white rounded hover:bg-gray-600">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showFlagModal() {
    document.getElementById('flagModal').classList.remove('hidden');
}
</script>
@endsection
