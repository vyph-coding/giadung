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
        'username',
        'name',
        'email',
        'phone',
        'password',
        'address',
        'residence_address',
        'workplace',
        'province_code',
        'district_code',
        'ward_code',
        'detail_address',
        'role',
        'status',
        'points',
        'avatar',
        'age',
        'gender',
        'friend_invite_code',
        'referral_code',
        'google_id',
        'cod_limit',
    ];

    protected static function booted()
    {
        static::creating(function ($user) {
            if (empty($user->referral_code)) {
                $user->referral_code = static::generateUniqueReferralCode();
            }
        });
    }

    public static function generateUniqueReferralCode()
    {
        do {
            $code = 'GD' . strtoupper(bin2hex(random_bytes(3))); // e.g. GDA1B2C3
        } while (static::where('referral_code', $code)->exists());

        return $code;
    }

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
            'points' => 'integer',
            'cod_limit' => 'decimal:2',
        ];
    }

    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function pointTransactions()
    {
        return $this->hasMany(PointTransaction::class);
    }

    public function userVouchers()
    {
        return $this->hasMany(UserVoucher::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function settings()
    {
        return $this->hasOne(UserSetting::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function friendships()
    {
        return $this->hasMany(Friendship::class, 'user_id');
    }

    public function receivedFriendships()
    {
        return $this->hasMany(Friendship::class, 'friend_id');
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function dailyCheckins()
    {
        return $this->hasMany(DailyCheckin::class);
    }

    public function warrantyRequests()
    {
        return $this->hasMany(WarrantyRequest::class);
    }

    public function gameAttempts()
    {
        return $this->hasMany(GameAttempt::class);
    }

    public function rewardRedemptions()
    {
        return $this->hasMany(RewardRedemption::class);
    }

    public function salesSchedules()
    {
        return $this->hasMany(SalesSchedule::class, 'user_id');
    }

    public function consultationsAssigned()
    {
        return $this->hasMany(Consultation::class, 'assigned_to');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isWarehouse(): bool
    {
        return $this->role === 'warehouse';
    }

    public function isSales(): bool
    {
        return $this->role === 'sales';
    }

    public function isShipper(): bool
    {
        return $this->role === 'shipper';
    }

    public function isTechnician(): bool
    {
        return $this->role === 'technician';
    }

    public function isStaff(): bool
    {
        return in_array($this->role, ['warehouse', 'sales', 'shipper', 'technician']);
    }

    public function hasAdminAccess(): bool
    {
        return in_array($this->role, ['admin', 'warehouse', 'sales', 'shipper', 'technician']);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function codRemittances()
    {
        return $this->hasMany(CodRemittance::class, 'shipper_id');
    }

    public function assignedDeliveries()
    {
        return $this->hasMany(Order::class, 'shipper_id');
    }

    /**
     * Tiền mặt COD shipper đang giữ chưa nộp về shop
     */
    public function getCurrentCashOnHandAttribute(): float
    {
        return (float) $this->assignedDeliveries()
            ->where('order_status', 'completed')
            ->where('cod_received_type', 'cash')
            ->whereNull('cod_reconciled_at')
            ->sum('total_amount');
    }

    /**
     * Hạn mức COD tối đa được giữ (mặc định 5.000.000đ nếu chưa set)
     */
    public function getEffectiveCodLimitAttribute(): float
    {
        return (float) ($this->cod_limit ?? 5000000);
    }

    /**
     * Hạn mức COD còn lại có thể nhận thêm
     */
    public function getCodRemainingLimitAttribute(): float
    {
        return max(0, $this->effective_cod_limit - $this->current_cash_on_hand);
    }

    /**
     * Kiểm tra xem shipper đã vượt hoặc chạm hạn mức chưa
     */
    public function isCodLimitExceeded(): bool
    {
        return $this->current_cash_on_hand >= $this->effective_cod_limit;
    }
}
