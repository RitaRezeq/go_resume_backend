<?php

namespace Modules\Applicant\app\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EducationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'university' => $this->university,
            'description' => $this->description,
            'grade' => $this->grade,
            'link' => $this->link,
            'pdf' => $this->pdf,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'applicant_id' => $this->applicant_id,
        ];
    }
}
