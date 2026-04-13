<?php

namespace App\Observers;

use App\Models\User;
use App\Jobs\CalculateTrustScoreJob;
use App\Jobs\ApplyAutomatedFraudActionsJob;

/**
 * UserObserver
 * 
 * Observes user model changes and triggers appropriate actions:
 * - Calculate trust score on user creation
 * - Recalculate on significant activity changes
 * - Apply automated fraud actions when score changes
 */
class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        // Queue trust score calculation for new users
        CalculateTrustScoreJob::dispatch($user->id);
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        // Check if significant fields changed that warrant recalculation
        $changedFields = $user->getChanges();

        // Recalculate if activity-related fields changed
        $activityFields = [
            'invite_count',
            'activity_score',
            'last_login_at',
            'ip_address',
            'device_fingerprint',
        ];

        foreach ($activityFields as $field) {
            if (array_key_exists($field, $changedFields)) {
                // Delay slightly to allow other updates to process
                CalculateTrustScoreJob::dispatch($user->id)->delay(now()->addSeconds(5));
                break;
            }
        }
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        // Recalculate score if user is restored
        CalculateTrustScoreJob::dispatch($user->id);
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
