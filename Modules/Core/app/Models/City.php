<?php

namespace Modules\Core\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Auth\app\Models\User;
use Modules\Company\app\Models\JobVacancy;

class City extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'iso_3166_3',
        'country_code',
        'name'
    ];

    public function jobVacancies(): HasMany
    {
        return $this->HasMany(JobVacancy::class);
    }
    public function users(): HasMany
    {
        return $this->HasMany(User::class);
    }

}
