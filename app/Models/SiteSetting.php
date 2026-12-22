<?php

namespace App\Models;

use App\Services\MediaStorage;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'institution_name',
        'tagline',
        'director_name',
        'director_title',
        'director_message',
        'director_photo_path',
        'vision',
        'mission',
        'history',
        'address',
        'phone',
        'email',
        'operating_hours',
    ];

    public function getDirectorPhotoUrlAttribute(): ?string
    {
        return MediaStorage::url($this->director_photo_path);
    }

    public function getMissionListAttribute(): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->mission))
        ));
    }
}
