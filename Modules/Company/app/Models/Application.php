<?php

namespace Modules\Company\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Applicant\app\Models\Applicant;

class Application extends Model
{
    protected $fillable = [
        'applicant_id',
        'job_vacancy_id',
        'similarity'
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
