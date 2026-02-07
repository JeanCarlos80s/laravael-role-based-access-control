<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static findOrFail($id)
 * @method static create(array $carData)
 */
class Car extends Model
{
    protected $fillable = ['make', 'model', 'year', 'color'];
}
