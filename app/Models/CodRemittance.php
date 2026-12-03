<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CodRemittance extends Model
{
    use HasFactory;

    protected $fillable = [
        'remittance_code',
        'shipper_id',
        'total_amount',
        'order_ids',
        'orders_count',
        'payment_method',
        'proof_image',
        'note',
        'status',
        'approved_by',
        'approved_at',
        'admin_note',
    ];

    protected $casts = [
        'order_ids' => 'array',
        'total_amount' => 'float',
        'approved_at' => 'datetime',
    ];

    public function shipper()
    {
        return $this->belongsTo(User::class, 'shipper_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getOrdersListAttribute()
    {
        if (empty($this->order_ids)) {
            return collect();
        }
        return Order::whereIn('id', $this->order_ids)->get();
    }

    public static function generateCode(): string
    {
        $prefix = 'NOP-' . date('Ymd') . '-';
        do {
            $code = $prefix . strtoupper(Str::random(4));
        } while (static::where('remittance_code', $code)->exists());

        return $code;
    }
}
