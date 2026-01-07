<?php

namespace Modules\Company\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryScale extends Model
{
    use HasFactory;

    protected $fillable = [
        'position',
        'salary',
        'company_id'
    ];
}
