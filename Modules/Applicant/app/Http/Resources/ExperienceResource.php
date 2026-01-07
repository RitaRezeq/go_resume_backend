<?php

namespace Modules\Applicant\app\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExperienceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'company_name' => $this->company_name,
            'currently_in' => $this->currently_in,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'applicant_id' => $this->applicant_id,
            'work_field_id' => $this->work_field_id,
            'region_id' => $this->region_id,
        ];
    }
}
