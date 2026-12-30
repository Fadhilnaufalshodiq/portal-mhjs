<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaGallery extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'image_url',
        'link',
        'file_pdf',
        'category',
        'event_date',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}