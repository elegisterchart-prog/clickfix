<?php

namespace App\Models;

use App\Models\RepairUpdate;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RepairRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','name','email','phone','device_type','device_model','serial_number',
        'problem_description','details','address','preferred_contact_time','priority','status','assigned_to','attachments',
        'quote_price','quote_message','quote_status'
    ];

    protected $casts = [
        'attachments' => 'array',
        'quote_price' => 'decimal:2',
    ];

    public function getStatusLabelAttribute(): string
    {
        return static::statusLabelFor($this->status);
    }

    public function getStatusGroupAttribute(): string
    {
        return static::statusGroupFor($this->status);
    }

    public function getQuoteStatusLabelAttribute(): string
    {
        return match ($this->quote_status) {
            'awaiting_admin' => 'รอเจ้าหน้าที่ส่งใบเสนอราคา',
            'sent_to_customer' => 'รอลูกค้ายืนยันใบเสนอราคา',
            'accepted' => 'ลูกค้ายืนยันใบเสนอราคาแล้ว',
            default => static::humanizeStatus($this->quote_status),
        };
    }

    public static function statusLabelFor(?string $status): string
    {
        return match (strtolower((string) $status)) {
            'pending', 'pending_quote', 'open', 'confirmed' => 'ระหว่างรอคิว',
            'in_progress' => 'กำลังดำเนินการ',
            'completed', 'closed' => 'เสร็จสิ้น',
            default => static::humanizeStatus($status),
        };
    }

    public static function statusGroupFor(?string $status): string
    {
        return match (strtolower((string) $status)) {
            'pending', 'pending_quote', 'open', 'confirmed' => 'waiting',
            'in_progress' => 'in_progress',
            'completed', 'closed' => 'completed',
            default => 'unknown',
        };
    }

    private static function humanizeStatus(?string $status): string
    {
        return $status === null || $status === ''
            ? 'ไม่ระบุสถานะ'
            : ucfirst(str_replace('_', ' ', $status));
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function updates()
    {
        return $this->hasMany(RepairUpdate::class, 'repair_request_id')->orderBy('created_at');
    }
}

