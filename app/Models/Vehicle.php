<?php

namespace App\Models;

use App\Models\Message;
use App\Models\User;
use App\Models\VehicleImage;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'user_id', 'brand', 'model', 'year', 'price', 'description',
        'engine_capacity', 'fuel_type', 'milage', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function images()
    {
        return $this->hasMany(VehicleImage::class);
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class , 'favorites');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}
