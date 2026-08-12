<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_name',
        'site_logo',
        'site_description',
        'facebook_url',
        'instagram_url',
        'whatsapp_url',
        'youtube_url',
        'email',
        'phone',
        'address',
        'working_hours_monday_thursday',
        'working_hours_friday',
        'working_hours_saturday_sunday',
        'copyright_year',
        'copyright_text',
    ];
}
