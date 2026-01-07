<?php

namespace Modules\Company\app\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'about' => $this->about,
            'vision' => $this->vision,
            'mission' => $this->mission,
            'location' => $this->location,
            // 'job_vacancies' => $this->jobVacancies,
            'policies' => $this->policies,
            'salary_scale' => $this->salary_scales
        ];
    }
}
