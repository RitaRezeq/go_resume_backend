<?php

namespace Modules\Applicant\app\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
          //  "applicant" => $this->applicant,
            "job_vacancy" => $this->jobVacancy,
            "similarity" => $this->similarity,
        ];
    }

}
