<?php

namespace Modules\Applicant\app\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicantIndexResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = $this->user;
        return [
            'id' => $user->id,
            'full_name' => $user->full_name,
            'email' => $user->email,
            'mobile' => $user->mobile,
            'linkedin' => $user->linkedin,
            'facebook' => $user->facebook,
            'instagram' => $user->instagram,
            'fcm_token' => $user->fcm_token,
            'website_link' => $user->website_link,
            'profile_image' => $user->profile_image,
            'cover_image' => $user->cover_image,
            'email_verified_at' => $user->email_verified_at,
            'sms_verified_at' => $user->sms_verified_at,
            'is_blocked' => $user->is_blocked,
            'applicant'=> $user->applicant
        ];
    }
}
