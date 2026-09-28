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
    ];

    public static function current(): self
    {
        return static::firstOrCreate(
            ['id' => 1],
            [
                'company_name' => 'DebtTrack Management',
                'description' => 'Debt and Lending Control System',
                'beem_sender_name' => 'INFO',
            ]
        );
    }
}
