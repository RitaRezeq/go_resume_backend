<?php

namespace Modules\Applicant\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Company\app\Models\JobVacancy;

class Saved extends Model
{
    protected $table = 'saved';

    protected $fillable = [
        'applicant_id',
        'job_vacancy_id'
    ];

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(Applicant::class);
    }

    public function jobVacancy(): BelongsTo
    {
        return $this->belongsTo(JobVacancy::class);
    }
}
