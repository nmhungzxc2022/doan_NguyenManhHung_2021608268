<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'invoice_number',
        'user_name',
        'user_email',
        'customer_phone',
        'customer_address',
        'course_title',
        'course_price',
        'total_amount',
        'status',
        'issued_at',
        'due_at',
        'paid_at',
        'notes',
        'payment_bank',
        'payment_card_number',
        'payment_card_holder',
        'payment_card_expiry',
        'payment_otp',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
        'due_at' => 'datetime',
        'paid_at' => 'datetime',
        'course_price' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    /**
     * Get the order associated with this invoice.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the user (from order) associated with this invoice.
     */
    public function user()
    {
        return $this->order->user();
    }

    /**
     * Generate unique invoice number in format: INV-YYYYMMDD-XXXXX
     */
    public static function generateInvoiceNumber(): string
    {
        $date = now()->format('Ymd');
        $count = self::whereDate('created_at', now())->count() + 1;
        return sprintf('INV-%s-%05d', $date, $count);
    }
}

