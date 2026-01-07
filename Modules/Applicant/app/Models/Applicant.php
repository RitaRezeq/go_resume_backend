<?php

namespace Modules\Applicant\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Auth\app\Models\User;
use Modules\Company\app\Models\Company;
use Modules\Company\app\Models\JobVacancy;

class Applicant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'dob',
        'gender',
        'resume',
        'bio',
        'user_id'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jobVacancies(): BelongsToMany
    {
        return $this->belongsToMany(JobVacancy::class, 'applications');
    }

    public function education(): HasMany
    {
        return $this->hasMany(Education::class);
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(Experience::class);
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class);
    }

    public function saved_jobs(): BelongsToMany
    {
        return $this->belongsToMany(JobVacancy::class,'saved');
    }

    public function favorite_companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class,'favorites');
    }

    public function pinned_by_companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class,'pins');
    }
}
