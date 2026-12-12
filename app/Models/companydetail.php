<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class companydetail extends Model
{
    protected $table = 'companydetails';

    protected $fillable = [
        'company_name',
        'address',
        'phone',
        'email',
        'fax',
        'tax_number',
        'vat_number',
        'iban',
        'swift_bic',
        'bank_name',
        'bank_account',
        'bank_address',
        'website',
        'logo',
        'facebook',
        'twitter',
        'instagram',
        'linkedin',
        'youtube',
        'tiktok',
        'github',
        'working_hours_weekdays',
        'working_hours_saturday',
        'working_hours_sunday',
        'stat_projects_completed',
        'stat_happy_clients',
        'stat_years_experience',
        'stat_support_label',
        'user_id',
    ];

    protected $casts = [
        'stat_projects_completed' => 'integer',
        'stat_happy_clients' => 'integer',
        'stat_years_experience' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
