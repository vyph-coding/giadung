<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarrantyRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'warranty_code',
        'user_id',
        'order_id',
        'order_code',
        'product_id',
        'product_name',
        'customer_name',
        'customer_phone',
        'customer_email',
        'customer_address',
        'serial_number',
        'purchase_date',
        'issue_description',
        'status',
        'resolution',
        'technician_notes',
        'fee',
        'received_at',
        'completed_at',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'received_at' => 'datetime',
        'completed_at' => 'datetime',
        'fee' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Map status to Vietnamese readable label
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Chờ tiếp nhận',
            'received' => 'Đã tiếp nhận máy',
            'processing' => 'Đang kiểm tra / Sửa chữa',
            'completed' => 'Đã hoàn tất & Trả máy',
            'rejected' => 'Từ chối bảo hành',
            default => 'Không xác định',
        };
    }

    /**
     * Map status to UI styling classes
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'pending' => [
                'bg' => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/20',
                'dot' => 'bg-amber-500',
                'text' => 'Chờ tiếp nhận',
                'step' => 1
            ],
            'received' => [
                'bg' => 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-500/10 dark:text-blue-400 dark:border-blue-500/20',
                'dot' => 'bg-blue-500',
                'text' => 'Đã tiếp nhận máy',
                'step' => 2
            ],
            'processing' => [
                'bg' => 'bg-purple-50 text-purple-700 border-purple-200 dark:bg-purple-500/10 dark:text-purple-400 dark:border-purple-500/20',
                'dot' => 'bg-purple-500',
                'text' => 'Đang kiểm tra / Sửa chữa',
                'step' => 3
            ],
            'completed' => [
                'bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20',
                'dot' => 'bg-emerald-500',
                'text' => 'Đã hoàn tất & Trả máy',
                'step' => 4
            ],
            'rejected' => [
                'bg' => 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/10 dark:text-rose-400 dark:border-rose-500/20',
                'dot' => 'bg-rose-500',
                'text' => 'Từ chối bảo hành',
                'step' => 0
            ],
            default => [
                'bg' => 'bg-slate-50 text-slate-700 border-slate-200',
                'dot' => 'bg-slate-500',
                'text' => 'Không rõ',
                'step' => 0
            ]
        };
    }

    /**
     * Generate unique warranty tracking code: BH-YYYYMMDD-XXXX
     */
    public static function generateWarrantyCode(): string
    {
        do {
            $code = 'BH-' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
        } while (static::where('warranty_code', $code)->exists());

        return $code;
    }
}
