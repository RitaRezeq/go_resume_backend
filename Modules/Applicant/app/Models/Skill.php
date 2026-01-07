<?php

namespace Modules\Applicant\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\Core\app\Models\WorkField;
use Spatie\Translatable\HasTranslations;

class Skill extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'work_field_id',
        'icon',
        'type',
        'name'
    ];
    public $translatable = ['name', 'type'];

    public function applicants(): BelongsToMany
    {
        return $this->belongsToMany(Applicant::class);
    }

    public function workField(): BelongsTo
    {
        return $this->belongsTo(WorkField::class);
    }
}
