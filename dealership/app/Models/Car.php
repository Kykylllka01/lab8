<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    protected $primaryKey = 'car_id';

    protected $fillable = [
        'brand_id',
        'model',
        'manufacture_year',
        'price',
        'foto',
    ];

    public static function getRules(): array
    {
        return [
            'brand_id' => 'required|exists:brands,brand_id',
            'model' => 'required|string|max:255',
            'manufacture_year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'price' => 'required|numeric|min:0',
            'foto' => 'nullable|string|max:255',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id', 'brand_id');
    }

    public function features(): BelongsToMany
    {
        return $this->belongsToMany(Feature::class, 'car_options', 'car_id', 'feature_id')
                    ->withPivot('installation_price')
                    ->withTimestamps();
    }

    public function carOptions(): HasMany
    {
        return $this->hasMany(CarOption::class, 'car_id', 'car_id');
    }
}
