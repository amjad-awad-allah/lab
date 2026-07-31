<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestImage extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'test_id',
        'image_path',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->created_at = $model->created_at ?? now();
        });
    }

    public function test(): BelongsTo
    {
        return $this->belongsTo(Test::class);
    }
}
