<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'title', 'short_description', 'full_description',
        'author_first_name', 'author_last_name',
        'thumbnail', 'screenshots', 'links',
        'education_level', 'class_level', 'year', 'project_type',
    ];

    public function files(): HasMany
    {
        return $this->hasMany(ProjectFile::class);
    }

    protected function authorName(): Attribute
    {
        return Attribute::get(
            fn () => trim($this->author_first_name . ' ' . $this->author_last_name)
        );
    }

    protected function screenshots(): Attribute
    {
        return $this->jsonList();
    }

    protected function links(): Attribute
    {
        return $this->jsonList();
    }

    // Επιστρέφει πάντα array, ακόμη και για παλιές ή διπλά κωδικοποιημένες τιμές.
    private function jsonList(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                while (is_string($value)) {
                    $decoded = json_decode($value, true);
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        return $value === '' ? [] : [$value];
                    }
                    $value = $decoded;
                }

                return array_values(array_filter((array) $value));
            },
            set: fn ($value) => json_encode(array_values(array_filter((array) $value))),
        );
    }
}
