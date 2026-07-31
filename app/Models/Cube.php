<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Cube extends Model
{
    use HasFactory;

    protected $fillable = [
        'serial_number',
        'lot_number',
        'color',
    ];

    public function testGroups(): HasMany
    {
        return $this->hasMany(TestGroup::class);
    }

    public function tests(): HasManyThrough
    {
        return $this->hasManyThrough(Test::class, TestGroup::class);
    }
}
