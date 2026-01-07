<?php

namespace Modules\Company\app\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Applicant\app\Http\Resources\ApplicantIndexResource;
use Modules\Auth\app\Http\Resources\UserResource;
use Modules\Core\app\Models\Country;
use Modules\Core\app\Models\WorkField;

class JobVacancyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'company' => new UserResource($this->company->user),
            'start_date' => $this->start_date,
            'type' => $this->type,
            'status' => $this->status,
            'gender' => $this->gender,
            'expected_salary' => $this->expected_salary,
            'expected_min_salary' => $this->expected_min_salary,
            'expected_max_salary' => $this->expected_max_salary,
            'max_salary' => $this->max_salary,
            'min_salary' => $this->min_salary,
            'position' => $this->position,
            'experience_years' => $this->experience_years,
            'work_hours' => $this->work_hours,
            'compensation' => $this->compensation,
            'description' => $this->description,
            'created_at' => $this->created_at,
            'benefits' => BenefitResource::collection($this->benefits),
            'work_field_id' => $this->work_field_id,
            'work_field' => WorkField::find($this->work_field_id)->name,
            'location' => $this->location,
            'city' => $this->city ? $this->city->name:null,
            'country' =>  $this->city? Country::where('country_code', $this->city->country_code)->first()->name:null,
            'is_my_job'=> auth()->user()->company? (auth()->user()->company->id ==$this->company_id): false,
        ];
    }

}
