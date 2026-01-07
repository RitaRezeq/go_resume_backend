<?php

namespace Modules\Company\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Translatable\HasTranslations;

class Benefit extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'description',
        'name'
    ];
    public $translatable = [
        'description',
        'name'
    ];
    public function jobVacancy(): BelongsToMany
    {
        return $this->belongsToMany(JobVacancy::class);
    }
}
