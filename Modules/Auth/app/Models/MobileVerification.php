<?php

namespace Modules\Auth\app\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MobileVerification extends Model
{
    use HasFactory;

    public $fillable = [
      'mobile',
      'verification_code',
    ];
}
