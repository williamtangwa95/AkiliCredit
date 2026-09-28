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

    public function isSettled(): bool
    {
        return (float) $this->remaining_amount <= 0;
    }

    public function calculateUrgency(): array
    {
        $status = $this->urgency_status;
        $deadline = $this->deadline_date ? Carbon::parse($this->deadline_date) : null;
        $remainingDays = $deadline ? Carbon::now()->startOfDay()->diffInDays($deadline->startOfDay(), false) : 0;

        return [
            'status' => $status,
            'label' => match($status) {
                'Normal' => '1. Kawaida',
                'Coming' => '2. Inakaribia',
                'Overdue' => '3. Inachelewa',
                'Critical' => '4. Hatari',
                default => 'Imelipwa'
            },
            'badge_class' => match($status) {
                'Normal' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'Coming' => 'bg-blue-50 text-[rgb(0,102,254)] border-blue-200',
                'Overdue' => 'bg-amber-50 text-amber-700 border-amber-200',
                'Critical' => 'bg-rose-50 text-rose-700 border-rose-200',
                default => 'bg-emerald-50 text-emerald-700 border-emerald-200'
            },
            'remaining_days' => max(0, $remainingDays),
        ];
    }

    public function getUrgencyBadgeColorAttribute(): string
    {
        return match ($this->urgency_status) {
            'Settled' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'Normal' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'Coming' => 'bg-blue-50 text-[rgb(0,102,254)] border-blue-200',
            'Overdue' => 'bg-amber-50 text-amber-700 border-amber-200',
            'Critical' => 'bg-rose-50 text-rose-700 border-rose-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    // Aliases for view flexibility
    public function getTotalCostAttribute(): float
    {
        return (float) $this->total_amount;
    }

    public function getRemainingBalanceAttribute(): float
    {
        return (float) $this->remaining_amount;
    }

    public function getDueDateAttribute(): ?Carbon
    {
        return $this->deadline_date ? Carbon::parse($this->deadline_date) : null;
    }

    public function getReceivedDateAttribute(): ?Carbon
    {
        return $this->invoice_date ? Carbon::parse($this->invoice_date) : null;
    }
}
