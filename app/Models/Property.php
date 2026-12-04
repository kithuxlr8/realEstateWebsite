<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'location',
        'price',
        'contact_number',
        'property_image',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
