<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Feature extends Model
{
    protected $primaryKey = 'feature_id';

    protected $fillable = [
        'feature_name',
        'description',
    ];

    public static $rules = [
        'feature_name' => 'required|string|max:255',
        'description' => 'nullable|string',
    ];

    public function cars(): BelongsToMany
    {
        return $this->belongsToMany(Car::class, 'car_options', 'feature_id', 'car_id')
                    ->withPivot('installation_price')
                    ->withTimestamps();
    }
}
