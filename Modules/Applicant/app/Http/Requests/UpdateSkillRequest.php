<?php

namespace Modules\Applicant\app\Http\Requests;

class UpdateSkillRequest extends \Illuminate\Foundation\Http\FormRequest
{
    public function rules()
    {
        return [
            'work_field_id' => ['sometimes', 'exists:work_fields,id'],
            'icon' => ['sometimes', 'mimes:svg'],
            'type' => ['sometimes', 'string'],
            'name' => ['sometimes', 'string']
        ];
    }
}
