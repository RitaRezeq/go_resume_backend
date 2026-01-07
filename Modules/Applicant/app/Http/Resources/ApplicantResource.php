<?php
namespace Modules\Applicant\app\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicantResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'dob' => $this->dob,
            'gender' => $this->gender,
            'resume' => $this->resume,
            'bio' => $this->bio,
            'education' => $this->education,
            'skills' => SkillResource::collection($this->skills),
            'experiences' => $this->experiences,
        ];
    }
}
