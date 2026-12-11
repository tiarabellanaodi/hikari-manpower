<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'requirements',
        'duration',
        'is_registrable',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_registrable' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Relasi pendaftar yang memilih program ini.
     */
    public function applicants(): HasMany
    {
        return $this->hasMany(Applicant::class);
    }
}
