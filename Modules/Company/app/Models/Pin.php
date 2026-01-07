<?php

namespace Modules\Company\app\Models;

use Illuminate\Database\Eloquent\Model;

class Pin extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'applicant_id',
        'company_id'
    ];

}
