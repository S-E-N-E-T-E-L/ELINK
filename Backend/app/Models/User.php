<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'user_type',
        'account_type',
        'is_admin',
        'is_suspended',
        'last_login_at',
        'earner_balance',
        'referral_balance',
        'referral_code',
        'ip_address',
        'device_fingerprint',
        'invite_count',
        'activity_score',
        'last_invite_at',
        'is_flagged',
        'fraud_status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get all referrals made by this user (users they invited)
     */
    public function referrals()
    {
        return $this->hasMany(Referral::class, 'referrer_id');
    }

    /**
     * Get the user who referred this user
     */
    public function referrer()
    {
        return $this->belongsTo(User::class, 'referrer_id');
    }

    /**
     * Get the trust score for this user
     */
    public function trustScore()
    {
        return $this->hasOne(TrustScore::class);
    }

    /**
     * Get the new-style trust score (from UserTrustScore model)
     */
    public function userTrustScore()
    {
        return $this->hasOne(UserTrustScore::class);
    }

    /**
     * Get all fraud flags for this user
     */
    public function fraudFlags()
    {
        return $this->hasMany(FraudFlag::class);
    }

    /**
     * Get all invite logs where user is the referrer
     */
    public function inviteLogs()
    {
        return $this->hasMany(InviteLog::class, 'referrer_id');
    }

    /**
     * Get all device fingerprints for this user
     */
    public function deviceFingerprints()
    {
        return $this->hasMany(DeviceFingerprint::class);
    }

    /**
     * Get the wallet for this user
     */
    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    /**
     * Get all rewards for this user
     */
    public function rewards()
    {
        return $this->hasMany(Reward::class);
    }

    /**
     * Get business wallet for this user (if business user)
     */
    public function businessWallet()
    {
        return $this->hasOne(BusinessWallet::class);
    }

    /**
     * Get business tasks posted by this user
     */
    public function businessTasks()
    {
        return $this->hasMany(BusinessTask::class);
    }

    /**
     * Get task submissions by this user (if earner)
     */
    public function taskSubmissions()
    {
        return $this->hasMany(TaskSubmission::class);
    }

    /**
     * Get payout requests made by this user (if earner)
     */
    public function payoutRequests()
    {
        return $this->hasMany(PayoutRequest::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            $user->referral_code = substr(md5(time()), 0, 8);
        });

        static::created(function ($user) {
            // Create trust score when user is created
            TrustScore::create([
                'user_id' => $user->id,
                'score' => 50,
            ]);
            // Create wallet when user is created
            Wallet::create([
                'user_id' => $user->id,
                'balance' => 0,
                'claimed' => 0,
            ]);
            
            // Create business wallet if user is a business user
            if ($user->user_type === 'business') {
                BusinessWallet::create([
                    'user_id' => $user->id,
                    'balance' => 0,
                    'total_funded' => 0,
                    'total_spent' => 0,
                    'is_verified' => false,
                ]);
            }
        });
    }
}
