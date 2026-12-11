<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Batch extends Model
{
    protected $fillable = [
        'name',
        'code',
        'quota',
        'registration_open_at',
        'registration_close_at',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'quota' => 'integer',
            'registration_open_at' => 'date',
            'registration_close_at' => 'date',
        ];
    }

    /**
     * Relasi pendaftar pada angkatan ini.
     */
    public function applicants(): HasMany
    {
        return $this->hasMany(Applicant::class);
    }
}
