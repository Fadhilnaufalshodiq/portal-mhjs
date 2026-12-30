<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyContacts extends Model
{
    protected $fillable = [
        'address',
        'phone',
        'email',
        'instagram_url',
        'youtube_url',
        'facebook_url',
        'maps_embed_url',
    ];
}
