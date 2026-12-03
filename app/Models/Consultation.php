<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'status',
        'assigned_to',
        'assigned_at',
        'consulted_at',
        'note',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'consulted_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignedStaff()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'assigned'  => 'Đang tư vấn',
            'completed' => 'Đã tư vấn xong',
            'cancelled' => 'Đã hủy',
            default     => 'Chờ tiếp nhận',
        };
    }
}
