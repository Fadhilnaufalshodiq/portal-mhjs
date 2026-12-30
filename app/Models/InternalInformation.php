<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternalInformation extends Model
{
    use HasFactory;

    protected $table = 'internal_informations';

    protected $fillable = [
        'user_id',
        'title',
        'content',
        'type',
        'attachment_url',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}