@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ __('Referral Analytics') }}</h1>
            <p class="text-gray-600">{{ __('Track your referral network and trust score') }}</p>
        </div>

        <!-- Trust Score Card -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <!-- Trust Score -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">{{ __('Trust Score') }}</p>
                        <p class="text-4xl font-bold text-indigo-600 mt-2">{{ $analytics['trust_score'] }}</p>
                        <p class="text-sm text-gray-500 mt-1">/100</p>
                    </div>
                    <div class="text-5xl">
                        @if($analytics['is_flagged'])
                            🚩
                        @elseif($analytics['trust_score'] >= 80)
                            ⭐
                        @elseif($analytics['trust_score'] >= 60)
                            ✓
                        @elseif($analytics['trust_score'] >= 40)
                            ⚠️
                        @else
                            ❌
                        @endif
                    </div>
                </div>
            </div>

            <!-- Total Invites -->
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">{{ __('Total Invites') }}</p>
                <p class="text-4xl font-bold text-green-600 mt-2">{{ $analytics['total_invites'] }}</p>
                <p class="text-xs text-gray-500 mt-2">
                    ✓ {{ $analytics['valid_referrals'] }} valid
                    @if($analytics['suspicious_referrals'] > 0)
                        | ⚠️ {{ $analytics['suspicious_referrals'] }} suspicious
                    @endif
                </p>
            </div>

            <!-- Valid Referrals -->
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">{{ __('Valid Referrals') }}</p>
                <p class="text-4xl font-bold text-blue-600 mt-2">{{ $analytics['valid_referrals'] }}</p>
                <p class="text-xs text-gray-500 mt-2">
                    {{ round(($analytics['valid_referrals'] / max($analytics['total_invites'], 1)) * 100) }}% conversion
                </p>
            </div>

            <!-- Status -->
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">{{ __('Account Status') }}</p>
                <div class="mt-2">
                    @if($analytics['is_flagged'])
                        <span class="inline-block px-3 py-1 text-sm font-semibold text-red-800 bg-red-100 rounded-full">
                            {{ __('Flagged') }}
                        </span>
                    @else
                        <span class="inline-block px-3 py-1 text-sm font-semibold text-green-800 bg-green-100 rounded-full">
                            {{ __('Good Standing') }}
                        </span>
                    @endif
                </div>
                @if($analytics['is_flagged'] && $analytics['flags_reason'])
                    <p class="text-xs text-red-600 mt-3">
                        {{ $analytics['flags_reason'] }}
                    </p>
                @endif
            </div>
        </div>

        <!-- Warnings Section -->
        @if($analytics['is_flagged'])
            <div class="bg-red-50 border border-red-200 rounded-lg p-6 mb-8">
                <h3 class="text-lg font-semibold text-red-900 mb-2">⚠️ {{ __('Suspicious Activity Detected') }}</h3>
                <p class="text-red-700 text-sm">
                    {{ $analytics['flags_reason'] ?? __('Your account has been flagged for suspicious activity.') }}
                </p>
            </div>
        @endif

        <!-- Navigation Tabs -->
        <div class="bg-white rounded-lg shadow mb-8 border-b">
            <nav class="flex space-x-8 px-6" aria-label="Tabs">
                <a href="{{ route('analytics.dashboard') }}" 
                   class="py-4 px-1 border-b-2 @if(Route::current()->getName() === 'analytics.dashboard') border-indigo-500 @else border-transparent @endif text-gray-700 hover:text-gray-900 hover:border-gray-300 font-medium text-sm">
                    {{ __('Overview') }}
                </a>
                <a href="{{ route('analytics.network') }}" 
                   class="py-4 px-1 border-b-2 @if(Route::current()->getName() === 'analytics.network') border-indigo-500 @else border-transparent @endif text-gray-700 hover:text-gray-900 hover:border-gray-300 font-medium text-sm">
                    {{ __('Network') }}
                </a>
                <a href="{{ route('analytics.trust-score') }}" 
                   class="py-4 px-1 border-b-2 @if(Route::current()->getName() === 'analytics.trust-score') border-indigo-500 @else border-transparent @endif text-gray-700 hover:text-gray-900 hover:border-gray-300 font-medium text-sm">
                    {{ __('Trust Details') }}
                </a>
            </nav>
        </div>

        <!-- Referral Network Section -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">{{ __('Your Referral Network') }}</h2>

            @if($analytics['referrals']->count() > 0)
                <div class="space-y-4">
                    @foreach($analytics['referrals'] as $referral)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="flex items-center space-x-4">
                                <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                                    <span class="text-indigo-600 font-semibold">{{ substr($referral->referred->name, 0, 1) }}</span>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $referral->referred->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $referral->referred->email }}</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="text-right">
                                    <p class="text-sm text-gray-600">{{ $referral->created_at->diffForHumans() }}</p>
                                    @if($referral->is_suspicious)
                                        <span class="inline-block px-2 py-1 text-xs font-semibold text-red-800 bg-red-100 rounded mt-1">
                                            {{ __('Suspicious') }}
                                        </span>
                                    @else
                                        <span class="inline-block px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded mt-1">
                                            {{ __('Valid') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 0a1 1 0 11-2 0 1 1 0 012 0zm-1 4a1 1 0 100-2 1 1 0 000 2z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">{{ __('No referrals yet') }}</h3>
                    <p class="mt-1 text-sm text-gray-500">{{ __('Share your referral link to get started!') }}</p>
                    <a href="{{ route('dashboard') }}" class="mt-4 inline-block px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                        {{ __('View Your Link') }}
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
