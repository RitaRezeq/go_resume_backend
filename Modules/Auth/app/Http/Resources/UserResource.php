<?php

namespace Modules\Auth\app\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Applicant\app\Http\Resources\ApplicantResource;
use Modules\Company\app\Http\Resources\CompanyResource;
use Modules\Core\app\Models\Country;
use Modules\Core\app\Models\View;

class UserResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'full_name' => $this->full_name,
            'is_blocked' => $this->is_blocked,
            'cover_image' => $this->cover_image ? url('storage/' . $this->cover_image) : null,
            'profile_image' => $this->profile_image ? url('storage/' . $this->profile_image) : null,
            'website_link' => $this->website_link,
            'instagram' => $this->instagram,
            'facebook' => $this->facebook,
            'linkedin' => $this->linkedin,
            'mobile' => $this->mobile,
            'email' => $this->email,
            'views' => $this->views->count(),
            'email_verified_at' => $this->email_verified_at,
            "sms_verified_at" => $this->sms_verified_at,
            'city' => $this->city ? $this->city->name : null,
            'country' => $this->city ? Country::where('country_code', $this->city->country_code)->first()->name : null,
            "work_field" => $this->workField,
            "locale" => $this->locale,
            'company' => new CompanyResource($this->company),
            'applicant' => new ApplicantResource($this->applicant),
        ];
    }
}
