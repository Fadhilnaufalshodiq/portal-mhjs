<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhoneExtension extends Model
{
    use HasFactory;

    protected $fillable = [
        'department',
        'area_name',
        'floor',
        'tower',
        'extension_number',
    ];
}