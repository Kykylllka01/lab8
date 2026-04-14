<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarOption extends Model
{
    protected $table = 'car_options';

    protected $fillable = [
        'car_id',
        'feature_id',
        'installation_price',
    ];

    public static $rules = [
        'car_id' => 'required|exists:cars,car_id',
        'feature_id' => 'required|exists:features,feature_id',
        'installation_price' => 'nullable|numeric|min:0',
    ];

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class, 'car_id', 'car_id');
    }

    public function feature(): BelongsTo
    {
        return $this->belongsTo(Feature::class, 'feature_id', 'feature_id');
    }
}
