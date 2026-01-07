<?php

namespace Modules\Company\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Modules\Applicant\app\Models\Applicant;
use Modules\Core\app\Models\City;
use Modules\Core\app\Models\Country;
use Modules\Core\app\Models\WorkField;

class JobVacancy extends Model
{
    use HasFactory;

    protected $fillable = [
        'start_date',
        'type',
        'gender',
        'status',
        'expected_salary',
        'max_salary',
        'min_salary',
        'position',
        'experience_years',
        'work_hours',
        'description',
        'compensation',
        'company_id',
        'city_id',
        'location',
        'work_field_id',
        'expected_min_salary',
        'expected_max_salary'
    ];


    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function applicants(): BelongsToMany
    {
        return $this->belongsToMany(Applicant::class, 'applications');
    }

    public function benefits(): BelongsToMany
    {
        return $this->belongsToMany(Benefit::class);
    }

    public function workField(): BelongsTo
    {
        return $this->belongsTo(WorkField::class);
    }

    public function saved_applicants(): BelongsToMany
    {
        return $this->belongsToMany(Applicant::class, 'saved');
    }

    public function scopeSearch($query, $search = '')
    {
        return $query->where('position', 'like', '%' . $search . '%')
            ->orWhere('description', 'like', '%' . $search . '%');
    }

    public function scopeMinSalary($query, $minSalary)
    {
        return $query->where('min_salary', '<=', $minSalary);
    }


    public function scopeMaxSalary($query, $maxSalary)
    {
        return $query->where('max_salary', '>=', $maxSalary);
    }
}
