<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'app_name',
        'institution_name',
        'logo_path',
        'address',
        'admin_email',
        'admin_whatsapp',
        'footer_text',
    ];
}
