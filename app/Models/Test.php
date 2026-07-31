<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Test extends Model
{
    use HasFactory;

    protected $fillable = [
        'test_group_id',
        'test_number',
        'measurement_c',
        'measurement_t',
        'notes',
    ];

    protected $casts = [
        'measurement_c' => 'decimal:4',
        'measurement_t' => 'decimal:4',
    ];

    /**
     * Calculate T/C Ratio dynamically.
     */
    public function getRatioAttribute(): ?float
    {
        if ($this->measurement_c !== null && (float)$this->measurement_c > 0 && $this->measurement_t !== null) {
            return round((float)$this->measurement_t / (float)$this->measurement_c, 4);
        }
        return null;
    }

    public function testGroup(): BelongsTo
    {
        return $this->belongsTo(TestGroup::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(TestImage::class);
    }
}
