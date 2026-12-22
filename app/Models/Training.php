<?php

namespace App\Models;

use App\Services\MediaStorage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Training extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'certification_type',
        'study_program_id',
        'organizer',
        'instructor',
        'start_date',
        'end_date',
        'schedule_time',
        'location',
        'mode',
        'quota',
        'fee',
        'status',
        'registration_link',
        'description',
        'syllabus',
        'poster_path',
        'is_featured',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'quota' => 'integer',
            'fee' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getPosterUrlAttribute(): ?string
    {
        return MediaStorage::url($this->poster_path);
    }

    public function getFormattedFeeAttribute(): string
    {
        return $this->fee === 0
            ? 'Gratis'
            : 'Rp ' . number_format($this->fee, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'open' => 'Pendaftaran Dibuka',
            'ongoing' => 'Sedang Berlangsung',
            'closed' => 'Pendaftaran Ditutup',
            'completed' => 'Selesai',
            default => ucfirst($this->status),
        };
    }

    public function getModeLabelAttribute(): string
    {
        return match ($this->mode) {
            'offline' => 'Tatap Muka (Offline)',
            'online' => 'Daring (Online)',
            'hybrid' => 'Hybrid',
            default => ucfirst($this->mode),
        };
    }
}
