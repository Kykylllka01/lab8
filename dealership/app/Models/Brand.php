<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    protected $primaryKey = 'brand_id';

    protected $fillable = [
        'brand_name',
        'country',
    ];

    public static $rules = [
        'brand_name' => 'required|string|max:255',
        'country' => 'required|string|max:255',
    ];

    public function cars(): HasMany
    {
        return $this->hasMany(Car::class, 'brand_id', 'brand_id');
    }
}
