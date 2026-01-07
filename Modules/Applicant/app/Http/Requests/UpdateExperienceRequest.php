<?php

namespace Modules\Applicant\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateExperienceRequest extends FormRequest
{
    public function rules()
    {
        return [
            'region_id' => ['sometimes', 'exists:regions,id'],
            'work_field_id' => ['sometimes', 'exists:work_fields,id'],
            'end_date' => ['required_if:currently_in,false', 'prohibited_if:currently_in,true', 'date'],
            'start_date' => ['sometimes', 'date'],
            'currently_in' => ['boolean'],
            'description' => ['sometimes', 'string'],
            'company_name' => ['sometimes', 'string'],
            'title' => ['sometimes', 'string'],
        ];
    }
}
