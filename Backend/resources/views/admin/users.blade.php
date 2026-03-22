@extends('layouts.app')

@section('content')
<div class="py-12 bg-gray-900 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-4xl font-bold text-white mb-2">{{ __('User Management') }}</h1>
                <p class="text-gray-400">{{ __('View and manage all system users') }}</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-600">
                ← Back to Dashboard
            </a>
        </div>

        <!-- Filters -->
        <div class="bg-gray-800 rounded-lg p-4 mb-6 border border-gray-700">
            <form method="GET" action="{{ route('admin.users') }}" class="flex gap-4">
                <input type="text" name="search" placeholder="Search by name, email, or code..." 
                       value="{{ request('search') }}" class="flex-1 px-4 py-2 bg-gray-700 text-white rounded border border-gray-600 placeholder-gray-400">
                <select name="trust_score" class="px-4 py-2 bg-gray-700 text-white rounded border border-gray-600">
                    <option value="">All Trust Scores</option>
                    <option value="flagged" @selected(request('trust_score') === 'flagged')>Flagged</option>
                    <option value="low" @selected(request('trust_score') === 'low')>Low (0-40)</option>
                    <option value="fair" @selected(request('trust_score') === 'fair')>Fair (41-60)</option>
                </select>
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                    {{ __('Filter') }}
                </button>
            </form>
        </div>

        <!-- Users Table -->
        <div class="bg-gray-800 rounded-lg shadow border border-gray-700 overflow-hidden">
            @if($users->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-900 border-b border-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-400">Name</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-400">Email</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-400">Referral Code</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-400">Trust Score</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-400">Wallet</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-400">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-400">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @foreach($users as $user)
                        <tr class="hover:bg-gray-700">
                            <td class="px-6 py-4 text-sm text-white font-medium">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-300">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-300">
                                <code class="bg-gray-700 px-2 py-1 rounded text-xs">{{ $user->referral_code }}</code>
                            </td>
                            <td class="px-6 py-4 text-sm font-bold">
                                @if($user->trustScore)
                                    <span class="text-indigo-400">{{ $user->trustScore->score }}/100</span>
                                @else
                                    <span class="text-gray-400">N/A</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if($user->wallet)
                                    <span class="text-green-400">{{ $user->wallet->balance }} pts</span>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if($user->trustScore && $user->trustScore->is_flagged)
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-red-900 text-red-200">🚩 Flagged</span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-900 text-green-200">✓ Active</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('admin.user-detail', $user) }}" class="text-indigo-400 hover:text-indigo-300">
                                    View Details →
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-700">
                {{ $users->links() }}
            </div>
            @else
            <div class="px-6 py-12 text-center">
                <p class="text-gray-400">{{ __('No users found') }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
