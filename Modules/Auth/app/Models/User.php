<?php

namespace Modules\Auth\app\Models;


use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Modules\Admin\app\Models\Report;
use Modules\Applicant\app\Models\Applicant;
use Modules\Company\app\Models\Company;
use Modules\Core\app\Models\City;
use Modules\Core\app\Models\Country;
use Modules\Core\app\Models\Notification;
use Modules\Core\app\Models\View;
use Modules\Core\app\Models\WorkField;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, HasApiTokens, SoftDeletes;


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'is_blocked',
        'email_verified_at',
        'sms_verified_at',
        'cover_image',
        'profile_image',
        'website_link',
        'instagram',
        'facebook',
        'linkedin',
        'mobile',
        'full_name',
        'email',
        'password',
        'fcm_token',
        'work_field_id',
        'city_id',
        'country_id',
        'locale'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'fcm_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function country(): HasOneThrough
    {
        return $this->hasOneThrough(Country::class,City::class);
    }
    public function company(): HasOne
    {
        return $this->hasOne(Company::class);
    }

    public function applicant(): HasOne
    {
        return $this->hasOne(Applicant::class);
    }

    public function workField(): BelongsTo
    {
        return $this->belongsTo(WorkField::class);
    }

    public function user_notifications(): BelongsToMany
    {
        return $this->belongsToMany(Notification::class, 'user_notifications');
    }
    public function views(): HasMany
    {
        return $this->hasMany(View::class, 'viewed_id');
    }

    public function scopeWorkField($query, $id)
    {
        return $query->where('work_field_id', $id);
    }

    public function scopeRegion($query, $id)
    {
        return $query->where('region_id', $id);
    }

    public function scopeSearch($query, $search = '')
    {
        return $query->where('full_name', 'like', '%' . $search . '%')
            ->orWhere('email', 'like', '%' . $search . '%')
            ->orWhere('linkedin', 'like', '%' . $search . '%')
            ->orWhere('facebook', 'like', '%' . $search . '%');
    }

    public function getTypeAttribute()
    {
        if ($this->company() != null) {
            return 'applicant';
        } else return 'applicant';
    }

    public function reported()
    {
        return $this->hasMany(Report::class);
    }

    public function reporter()
    {
        return $this->hasMany(Report::class);
    }
}
