<?php

namespace Modules\Core\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Applicant\app\Models\Experience;
use Modules\Applicant\app\Models\Skill;
use Modules\Auth\app\Models\User;
use Modules\Company\app\Models\JobVacancy;
use Spatie\Translatable\HasTranslations;

class WorkField extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'icon',
        'name'
    ];

    public $translatable = ['name'];

    public function users(): HasMany
    {
        return $this->HasMany(User::class);
    }

    public function experiences(): HasMany
    {
        return $this->HasMany(Experience::class);
    }

    public function skills(): HasMany
    {
        return $this->HasMany(Skill::class);
    }

    public function jobVacancies(): HasMany
    {
        return $this->HasMany(JobVacancy::class);
    }
}
