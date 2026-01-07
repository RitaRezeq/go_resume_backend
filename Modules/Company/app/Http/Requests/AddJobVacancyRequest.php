<?php

namespace Modules\Company\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddJobVacancyRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'start_date' => ['sometimes', 'after:today'],
            'type' => ['required', 'in:contract,full_time,part_time,task_based,out_sourcing'],
            'compensation' => ['required', 'in:hourly_pay,salary'],
            'gender' => ['sometimes', 'in:f,m'],
            'max_salary' => ['required', 'numeric', 'min:1'],
            'min_salary' => ['required', 'numeric', 'min:1'],
            'expected_max_salary' => ['sometimes', 'numeric', 'min:1'],
            'expected_min_salary' => ['sometimes', 'numeric', 'min:1'],
            'position' => ['required', 'string'],
            'experience_years' => ['sometimes', 'integer'],
            'work_hours' => ['sometimes', 'integer'],
            'description' => ['sometimes', 'string'],
            'location' => ['sometimes', 'string'],
            'city_id' => ['exists:cities,id'],
            'work_field_id' => ['required', 'exists:work_fields,id'],
            'benefits' => ['array'],
            'benefits.*' => ['exists:benefits,id'],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }
}
