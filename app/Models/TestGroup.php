<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TestGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'cube_id',
        'name',
        'unit',
        'number_of_tests',
    ];

    public function cube(): BelongsTo
    {
        return $this->belongsTo(Cube::class);
    }

    public function tests(): HasMany
    {
        return $this->hasMany(Test::class)->orderBy('test_number', 'asc');
    }
}
