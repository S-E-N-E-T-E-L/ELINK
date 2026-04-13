@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ __('Trust Score Details') }}</h1>
            <p class="text-gray-600">{{ __('Understand your trust rating and how to improve it') }}</p>
        </div>

        <!-- Navigation Tabs -->
        <div class="bg-white rounded-lg shadow mb-8 border-b">
            <nav class="flex space-x-8 px-6" aria-label="Tabs">
                <a href="{{ route('analytics.dashboard') }}" 
                   class="py-4 px-1 border-b-2 border-transparent text-gray-700 hover:text-gray-900 hover:border-gray-300 font-medium text-sm">
                    {{ __('Overview') }}
                </a>
                <a href="{{ route('analytics.network') }}" 
                   class="py-4 px-1 border-b-2 border-transparent text-gray-700 hover:text-gray-900 hover:border-gray-300 font-medium text-sm">
                    {{ __('Network') }}
                </a>
                <a href="{{ route('analytics.trust-score') }}" 
                   class="py-4 px-1 border-b-2 border-indigo-500 text-gray-900 font-medium text-sm">
                    {{ __('Trust Details') }}
                </a>
            </nav>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Trust Score -->
            <div class="lg:col-span-2">
                <!-- Score Card -->
                <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg shadow-lg p-8 text-white mb-8">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <p class="text-indigo-100 text-sm font-medium">{{ __('Your Trust Score') }}</p>
                            <p class="text-6xl font-bold mt-2">{{ $trustScore->score }}<span class="text-3xl">/100</span></p>
                        </div>
                        <div class="text-8xl opacity-80">
                            @if($trustScore->is_flagged)
                                🚩
                            @elseif($trustScore->score >= 80)
                                ⭐
                            @elseif($trustScore->score >= 60)
                                ✓
                            @elseif($trustScore->score >= 40)
                                ⚠️
                            @else
                                ❌
                            @endif
                        </div>
                    </div>

                    <!-- Score Level -->
                    <div class="bg-white bg-opacity-20 rounded-lg p-4">
                        <p class="text-sm font-medium">{{ __('Rating') }}</p>
                        <p class="text-2xl font-semibold mt-1">
                            @if($trustScore->is_flagged)
                                🚩 {{ __('Flagged') }}
                            @elseif($trustScore->score >= 80)
                                ⭐ {{ __('Excellent') }}
                            @elseif($trustScore->score >= 60)
                                ✓ {{ __('Good') }}
                            @elseif($trustScore->score >= 40)
                                ⚠️ {{ __('Fair') }}
                            @else
                                ❌ {{ __('Low') }}
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Score Breakdown -->
                <div class="bg-white rounded-lg shadow p-6 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">{{ __('Score Calculation') }}</h2>

                    <div class="space-y-4">
                        <!-- Base Score -->
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-semibold text-gray-900">{{ __('Base Score') }}</p>
                                <p class="text-sm text-gray-500">{{ __('Starting score for all users') }}</p>
                            </div>
                            <p class="text-2xl font-bold text-green-600">+50</p>
                        </div>

                        <!-- Invite Bonus -->
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-semibold text-gray-900">{{ __('Invite Bonus') }}</p>
                                <p class="text-sm text-gray-500">+5 points per valid referral ({{ $analytics['valid_referrals'] }} valid × 5)</p>
                            </div>
                            <p class="text-2xl font-bold text-green-600">+{{ $analytics['valid_referrals'] * 5 }}</p>
                        </div>

                        <!-- Suspicious Penalty -->
                        @if($trustScore->suspicious_count > 0)
                            <div class="flex items-center justify-between p-4 bg-red-50 rounded-lg border border-red-200">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ __('Suspicious Activity Penalty') }}</p>
                                    <p class="text-sm text-gray-500">-10 points per suspicious activity ({{ $trustScore->suspicious_count }} detected × 10)</p>
                                </div>
                                <p class="text-2xl font-bold text-red-600">-{{ $trustScore->suspicious_count * 10 }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- How to Improve -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                    <h3 class="text-lg font-bold text-blue-900 mb-4">{{ __('How to Improve Your Trust Score') }}</h3>
                    <ul class="space-y-3 text-blue-900">
                        <li class="flex items-start">
                            <span class="text-2xl mr-3">✓</span>
                            <span>{{ __('Invite legitimate users who use your referral link') }}</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-2xl mr-3">✓</span>
                            <span>{{ __('Avoid suspicious patterns (too many invites in short time)') }}</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-2xl mr-3">✓</span>
                            <span>{{ __('Share your link naturally with different people') }}</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-2xl mr-3">✓</span>
                            <span>{{ __('Keep your referrals active and engaged') }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Sidebar Stats -->
            <div>
                <!-- Activity Stats -->
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">{{ __('Activity Stats') }}</h3>

                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-600">{{ __('Total Invites') }}</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $analytics['total_invites'] }}</p>
                        </div>

                        <div class="border-t pt-4">
                            <p class="text-sm text-gray-600">{{ __('Valid Referrals') }}</p>
                            <p class="text-3xl font-bold text-green-600">{{ $analytics['valid_referrals'] }}</p>
                        </div>

                        <div class="border-t pt-4">
                            <p class="text-sm text-gray-600">{{ __('Suspicious Invites') }}</p>
                            <p class="text-3xl font-bold text-red-600">{{ $analytics['suspicious_referrals'] }}</p>
                        </div>

                        @if($trustScore->last_invite_at)
                            <div class="border-t pt-4">
                                <p class="text-sm text-gray-600">{{ __('Last Invite') }}</p>
                                <p class="font-semibold text-gray-900">{{ $trustScore->last_invite_at->diffForHumans() }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Conversion Rate -->
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">{{ __('Conversion Rate') }}</h3>

                    <div class="relative w-32 h-32 mx-auto mb-4">
                        <svg class="transform -rotate-90" width="100%" height="100%" viewBox="0 0 100 100">
                            <circle
                                cx="50"
                                cy="50"
                                r="45"
                                stroke="#e5e7eb"
                                stroke-width="8"
                                fill="none"
                            />
                            <circle
                                cx="50"
                                cy="50"
                                r="45"
                                stroke="currentColor"
                                stroke-width="8"
                                fill="none"
                                class="text-green-500"
                                style="stroke-dasharray: {{ (($analytics['valid_referrals'] / max($analytics['total_invites'], 1)) * 282.6) }}, 282.6"
                            />
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="text-center">
                                <p class="text-3xl font-bold text-gray-900">
                                    {{ round(($analytics['valid_referrals'] / max($analytics['total_invites'], 1)) * 100) }}%
                                </p>
                            </div>
                        </div>
                    </div>

                    <p class="text-center text-sm text-gray-600">
                        {{ $analytics['valid_referrals'] }} / {{ $analytics['total_invites'] }} invites converted
                    </p>
                </div>

                <!-- Warnings -->
                @if($trustScore->is_flagged)
                    <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-red-900 mb-3">⚠️ {{ __('Account Flagged') }}</h3>
                        <p class="text-sm text-red-700">{{ $trustScore->flags_reason }}</p>
                    </div>
                @elseif($trustScore->suspicious_count > 0)
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-yellow-900 mb-3">⚠️ {{ __('Attention') }}</h3>
                        <p class="text-sm text-yellow-700">
                            {{ $trustScore->suspicious_count }} suspicious pattern(s) detected. Keep your referral behavior natural.
                        </p>
                    </div>
                @else
                    <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-green-900 mb-3">✓ {{ __('Good Standing') }}</h3>
                        <p class="text-sm text-green-700">{{ __('Your account is in good standing. Keep it up!') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
