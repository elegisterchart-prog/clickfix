<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'items',
        'total',
        'status',
        'assigned_to',
        'notes',
        'attachments',
    ];

    protected $casts = [
        'items' => 'array',
        'attachments' => 'array',
        'total' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function statusUpdates()
    {
        return $this->hasMany(OrderStatusUpdate::class, 'order_id')->orderBy('created_at');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'new' => 'รอชำระเงิน',
            'paid' => 'ชำระเงินแล้ว',
            'awaiting_dispatch' => 'รอจัดส่ง',
            'processing', 'preparing' => 'กำลังเตรียมสินค้า',
            'awaiting_test' => 'กำลังทดสอบ/ตรวจสอบ',
            'dispatched' => 'จัดส่งแล้ว',
            'completed' => 'สำเร็จ',
            'cancelled' => 'ยกเลิก',
            default => 'รอติดตาม',
        };
    }

    public function getStatusStepAttribute(): int
    {
        return match ($this->status) {
            'new' => 1,
            'paid' => 2,
            'awaiting_dispatch', 'processing', 'preparing' => 3,
            'awaiting_test' => 4,
            'dispatched' => 5,
            'completed' => 6,
            'cancelled' => 0,
            default => 1,
        };
    }

    public static function statusOptions(): array
    {
        return [
            'new' => 'รอชำระเงิน',
            'paid' => 'ชำระเงินแล้ว',
            'awaiting_dispatch' => 'รอจัดส่ง',
            'processing' => 'กำลังเตรียมสินค้า',
            'awaiting_test' => 'กำลังทดสอบ/ตรวจสอบ',
            'dispatched' => 'จัดส่งแล้ว',
            'completed' => 'สำเร็จ',
            'cancelled' => 'ยกเลิก',
        ];
    }
}
