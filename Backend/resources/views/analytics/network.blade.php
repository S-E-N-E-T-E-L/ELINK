@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ __('Referral Network') }}</h1>
            <p class="text-gray-600">{{ __('View all users you have referred') }}</p>
        </div>

        <!-- Navigation Tabs -->
        <div class="bg-white rounded-lg shadow mb-8 border-b">
            <nav class="flex space-x-8 px-6" aria-label="Tabs">
                <a href="{{ route('analytics.dashboard') }}" 
                   class="py-4 px-1 border-b-2 border-transparent text-gray-700 hover:text-gray-900 hover:border-gray-300 font-medium text-sm">
                    {{ __('Overview') }}
                </a>
                <a href="{{ route('analytics.network') }}" 
                   class="py-4 px-1 border-b-2 border-indigo-500 text-gray-900 font-medium text-sm">
                    {{ __('Network') }}
                </a>
                <a href="{{ route('analytics.trust-score') }}" 
                   class="py-4 px-1 border-b-2 border-transparent text-gray-700 hover:text-gray-900 hover:border-gray-300 font-medium text-sm">
                    {{ __('Trust Details') }}
                </a>
            </nav>
        </div>

        <!-- Network Grid -->
        @if($referrals->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($referrals as $referral)
                    <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                        <div class="p-6">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
                                    <span class="text-lg font-semibold text-indigo-600">{{ substr($referral->referred->name, 0, 1) }}</span>
                                </div>
                                <div class="ml-4 flex-1">
                                    <h3 class="font-semibold text-gray-900">{{ $referral->referred->name }}</h3>
                                    <p class="text-sm text-gray-500">{{ $referral->referred->email }}</p>
                                </div>
                            </div>

                            <div class="border-t pt-4 mt-4">
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <p class="text-gray-600">{{ __('Joined') }}</p>
                                        <p class="font-semibold text-gray-900">{{ $referral->created_at->format('M d, Y') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-600">{{ __('Status') }}</p>
                                        @if($referral->is_suspicious)
                                            <span class="inline-block px-2 py-1 text-xs font-semibold text-red-800 bg-red-100 rounded">
                                                ⚠️ {{ __('Suspicious') }}
                                            </span>
                                        @else
                                            <span class="inline-block px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded">
                                                ✓ {{ __('Valid') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- User's Referrals Count -->
                            <div class="border-t pt-4 mt-4">
                                <p class="text-sm text-gray-600 mb-2">{{ __('Their Referrals') }}</p>
                                <p class="text-2xl font-bold text-indigo-600">{{ $referral->referred->referrals()->count() }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Summary -->
            <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
                <p class="text-blue-900">
                    {{ __('Total Referrals: :count', ['count' => $referrals->count()]) }} • 
                    {{ __('Valid: :valid', ['valid' => $referrals->where('is_suspicious', false)->count()]) }} •
                    {{ __('Suspicious: :suspicious', ['suspicious' => $referrals->where('is_suspicious', true)->count()]) }}
                </p>
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M19 12a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <h3 class="text-2xl font-semibold text-gray-900 mb-2">{{ __('No Network Yet') }}</h3>
                <p class="text-gray-600 mb-6">{{ __('Start inviting people using your referral link to build your network') }}</p>
                <a href="{{ route('dashboard') }}" class="inline-block px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium">
                    {{ __('Get Your Referral Link') }}
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
