<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Part extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'serialnumber',
        'car_id',
    ];

    /**
     * Get the car that owns the part.
     */
    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    /**
     * Scope a query to search parts by name or serial number.
     */
    public function scopeSearch($query, $search)
    {
        return $query->when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                ->orWhere('serialnumber', 'like', "%{$search}%");
        });
    }

    /**
     * Scope a query to filter parts by car.
     */
    public function scopeByCar($query, $carId)
    {
        return $query->when($carId, function ($query, $carId) {
            return $query->where('car_id', $carId);
        });
    }
}
