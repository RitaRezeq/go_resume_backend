<?php

namespace Modules\Applicant\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddExperienceRequest extends FormRequest
{
    public function rules()
    {
        return [
            'region_id' => ['sometimes', 'exists:regions,id'],
            'work_field_id' => ['required', 'exists:work_fields,id'],
            'end_date' => ['required_if:currently_in,false', 'prohibited_if:currently_in,true', 'date'],
            'start_date' => ['required', 'date'],
            'currently_in' => ['boolean'],
            'description' => ['sometimes', 'string'],
            'company_name' => ['sometimes', 'string'],
            'title' => ['required', 'string'],
        ];
    }

}
