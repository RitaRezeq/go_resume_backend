<?php

namespace Modules\Applicant\app\Models;


use App\Models\Core\WorkField;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Experience extends Model
{
    use HasFactory;

    protected $fillable = [
        'region_id',
        'work_field_id',
        'applicant_id',
        'end_date',
        'start_date',
        'currently_in',
        'company_name',
        'description',
        'title'
    ];

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(Applicant::class);
    }

    public function workField(): BelongsTo
    {
        return $this->belongsTo(WorkField::class);
    }
}
