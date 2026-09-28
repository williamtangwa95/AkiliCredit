<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Debt extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'cargo_transporter',
        'cargo_receiver',
        'description',
        'invoice_date',
        'deadline_date',
        'total_amount',
        'remaining_amount',
        'attachment_path',
        'supplier_id',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'invoice_date' => 'date',
            'deadline_date' => 'date',
            'total_amount' => 'decimal:2',
            'remaining_amount' => 'decimal:2',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(SupplierPayment::class, 'debt_id')->orderBy('payment_date', 'desc');
    }

    public function getPaidAmountAttribute(): float
    {
        return (float) ($this->total_amount - $this->remaining_amount);
    }

    public function getAgingPercentageAttribute(): float
    {
        $totalDays = Carbon::parse($this->invoice_date)->diffInDays(Carbon::parse($this->deadline_date), false);
        if ($totalDays <= 0) {
            return 0.0;
        }

        $remainingDays = Carbon::now()->startOfDay()->diffInDays(Carbon::parse($this->deadline_date)->startOfDay(), false);
        return round(($remainingDays / $totalDays) * 100, 2);
    }

    public function getUrgencyStatusAttribute(): string
    {
        if ($this->remaining_amount <= 0) {
            return 'Settled';
        }

        $percentage = $this->aging_percentage;

        if ($percentage >= 50) {
            return 'Normal';
        } elseif ($percentage > 25 && $percentage < 50) {
            return 'Coming';
        } elseif ($percentage > 0 && $percentage <= 25) {
            return 'Overdue';
        } else {
            return 'Critical';
        }
    }

    public function getUrgencyBadgeColorAttribute(): string
    {
        return match ($this->urgency_status) {
            'Settled' => 'bg-emerald-100 text-emerald-800 border-emerald-300 dark:bg-emerald-950 dark:text-emerald-300',
            'Normal' => 'bg-green-100 text-green-800 border-green-300 dark:bg-green-950 dark:text-green-300',
            'Coming' => 'bg-blue-100 text-blue-800 border-blue-300 dark:bg-blue-950 dark:text-blue-300',
            'Overdue' => 'bg-amber-100 text-amber-800 border-amber-300 dark:bg-amber-950 dark:text-amber-300',
            'Critical' => 'bg-rose-100 text-rose-800 border-rose-300 dark:bg-rose-950 dark:text-rose-300',
            default => 'bg-gray-100 text-gray-800 border-gray-300',
        };
    }
}
