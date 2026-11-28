<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_ORDERED = 'Ordered';
    public const STATUS_IN_PROCESS = 'In process';
    public const STATUS_IN_ROUTE = 'In route';
    public const STATUS_DELIVERED = 'Delivered';

    public const STATUSES = [
        self::STATUS_ORDERED,
        self::STATUS_IN_PROCESS,
        self::STATUS_IN_ROUTE,
        self::STATUS_DELIVERED,
    ];

    protected $fillable = [
        'invoice_number',
        'customer_name',
        'customer_number',
        'fiscal_info',
        'ordered_at',
        'delivery_address',
        'notes',
        'user_id',
        'employee_id',
        'branch_id',
        'total_amount',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'ordered_at' => 'datetime',
            'total_amount' => 'decimal:2',
        ];
    }

    public static function generateNextInvoiceNumber(): string
    {
        $nextNumber = (static::withTrashed()->max('id') ?? 0) + 1;

        do {
            $invoice = 'KOP-' . str_pad((string) $nextNumber, 5, '0', STR_PAD_LEFT);$nextNumber++;
        } while (static::withTrashed()->where('invoice_number', $invoice)->exists());

        return $invoice;
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}