<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id',
        'created_by',
        'name',
        'location',
        'registered_date',
        'min_members',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'registered_date' => 'date',
            'min_members' => 'integer',
        ];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function borrowers(): HasMany
    {
        return $this->hasMany(Borrower::class, 'group_id');
    }

    public function meetsMinimumMembers(): bool
    {
        $count = $this->borrowers_count ?? $this->borrowers()->count();

        return $count >= (int) $this->min_members;
    }
}
