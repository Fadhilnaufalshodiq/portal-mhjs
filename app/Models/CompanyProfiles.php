<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfiles extends Model
{
    protected $fillable = [
        'title',
        'history',
        'vision',
        'mission',
        'image_url',
    ];
    //
}
