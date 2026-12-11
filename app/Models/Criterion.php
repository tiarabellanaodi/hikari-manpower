<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Criterion extends Model
{
    protected $table = 'criteria';

    protected $fillable = [
        'code',
        'name',
        'type',
        'input_source',
        'weight',
        'min_score',
        'max_score',
        'scale_description',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'decimal:2',
            'min_score' => 'decimal:2',
            'max_score' => 'decimal:2',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Relasi seluruh nilai pendaftar untuk kriteria ini.
     */
    public function scores(): HasMany
    {
        return $this->hasMany(Score::class);
    }
}
