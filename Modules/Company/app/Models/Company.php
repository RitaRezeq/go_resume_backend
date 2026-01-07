<?php

namespace Modules\Company\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Applicant\app\Models\Applicant;
use Modules\Auth\app\Models\User;

class Company extends User
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'location',
        'culture',
        'about',
        'mission',
        'vision'
    ];

    public function jobVacancies(): HasMany
    {
        return $this->hasMany(JobVacancy::class);
    }

    public function policies(): HasMany
    {
        return $this->hasMany(Policy::class);
    }

    public function salary_scales(): HasMany
    {
        return $this->hasMany(SalaryScale::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function favorite_by_applicants(): BelongsToMany
    {
        return $this->belongsToMany(Applicant::class,'favorites');
    }

    public function pinned_applicants(): BelongsToMany
    {
        return $this->belongsToMany(Applicant::class,'pins');
    }
}
