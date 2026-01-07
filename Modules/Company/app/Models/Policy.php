<?php
namespace Modules\Company\app\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Policy extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'description',
        'title'
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
