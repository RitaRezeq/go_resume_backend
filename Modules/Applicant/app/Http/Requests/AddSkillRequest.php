<?php

namespace Modules\Applicant\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddSkillRequest extends FormRequest
{
    public function rules()
    {
        return [
            'work_field_id' => ['required', 'exists:work_fields,id'],
            'icon' => ['sometimes', 'mimes:svg'],
            'type' => ['sometimes', 'string'],
            'name' => ['required', 'string']
        ];
    }
}
