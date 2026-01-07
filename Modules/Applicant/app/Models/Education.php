<?php
namespace Modules\Applicant\app\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Education extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicant_id',
        'end_date',
        'start_date',
        'pdf',
        'link',
        'grade',
        'description',
        'university',
        'name'
    ];


    public function applicant(): BelongsTo
    {
        return $this->belongsTo(Applicant::class);
    }
}
