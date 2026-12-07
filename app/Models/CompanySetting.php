<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'registration_number',
        'phone',
        'email',
        'address',
        'description',
        'notification_receiver_email',
        'notification_receiver_phone',
        'beem_api_key',
        'beem_secret_key',
        'beem_sender_name',
        'logo_path',
        'require_min_group_members_for_loan',
        'prevent_multiple_active_loans',
    ];

    protected function casts(): array
    {
        return [
            'require_min_group_members_for_loan' => 'boolean',
            'prevent_multiple_active_loans' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return static::firstOrCreate(
            ['id' => 1],
            [
                'company_name' => 'AkiliCredit System',
                'description' => 'Debt and Lending Control System',
                'beem_sender_name' => 'INFO',
            ]
        );
    }
}
