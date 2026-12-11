<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Applicant extends Model
{
    protected $fillable = [
        'registration_code',
        'batch_id',
        'program_id',
        'full_name',
        'nik',
        'gender',
        'birth_place',
        'birth_date',
        'whatsapp_number',
        'email',
        'domicile',
        'address',
        'education_level',
        'major',
        'school_name',
        'graduation_year',
        'has_incurable_infectious_disease',
        'has_severe_disease',
        'has_unhealed_fracture',
        'has_color_blindness',
        'health_notes',
        'data_consent_at',
        'status',
        'filter_reason',
        'admin_notes',
        'saw_score',
        'saw_rank',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'graduation_year' => 'integer',
            'has_incurable_infectious_disease' => 'boolean',
            'has_severe_disease' => 'boolean',
            'has_unhealed_fracture' => 'boolean',
            'has_color_blindness' => 'boolean',
            'data_consent_at' => 'datetime',
            'saw_score' => 'decimal:6',
            'saw_rank' => 'integer',
        ];
    }

    /**
     * Relasi angkatan pendaftaran.
     */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    /**
     * Relasi program yang dipilih.
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    /**
     * Relasi berkas persyaratan milik pendaftar.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(ApplicantDocument::class);
    }

    /**
     * Relasi nilai kriteria SAW milik pendaftar.
     */
    public function scores(): HasMany
    {
        return $this->hasMany(Score::class);
    }
}
