<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $id = $this->route('id') ?? $this->id ?? null;

        return [
            'name_ar' => ['required', 'regex:/^[\p{Arabic}\s]+$/u'],
            'name_en' => ['required', 'regex:/^[A-Za-z\s]+$/'],
            'email' => [
                'nullable',
                'email',
                Rule::unique('students', 'email')->ignore($id),
            ],
            'password' => ['required_with:email', 'nullable', 'string', 'min:6'],
            'gender_id' => ['required', 'exists:genders,id'],
            'nationalitie_id' => ['required', 'exists:Nationalities,id'],
            'blood_id' => ['required', 'exists:type__bloods,id'],
            'Date_Birth' => ['required', 'date'],
            'section_id' => ['required', 'exists:Sections,id'],
            'parent_id' => ['required', 'exists:my_parents,id'],
            'academic_year' => ['required', 'string'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     * Messages use the standard validation lines and substitute the translated attribute name.
     *
     * @return array
     */
    public function messages(): array
    {
        $t = function ($key) {
            return trans('add_parent_validation.' . $key);
        };

        return [
            'name_ar.required' => trans('validation.required'),
            'name_ar.regex' => trans('validation.regex'),
            'name_en.required' => trans('validation.required'),
            'name_en.regex' => trans('validation.regex'),

            'email.required' => trans('validation.required'),
            'email.email' => trans('validation.email'),
            'email.unique' => trans('validation.unique'),

            'password.required' => trans('validation.required_if'),
            'password.min' => trans('validation.min.string', ['min' => 6]),

            'gender_id.required' => trans('validation.required'),
            'gender_id.exists' => trans('validation.exists'),

            'nationalitie_id.required' => trans('validation.required'),
            'nationalitie_id.exists' => trans('validation.exists'),

            'blood_id.required' => trans('validation.required'),
            'blood_id.exists' => trans('validation.exists'),

            'Date_Birth.required' => trans('validation.required'),
            'Date_Birth.date' => trans('validation.date'),

            'section_id.required' => trans('validation.required'),
            'section_id.exists' => trans('validation.exists'),

            'parent_id.required' => trans('validation.required'),
            'parent_id.exists' => trans('validation.exists'),

            'academic_year.required' => trans('validation.required'),
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes(): array
    {
        return [
            'name_ar' => trans('add_parent_validation.name_ar'),
            'name_en' => trans('add_parent_validation.name_en'),
            'email' => trans('add_parent_validation.Email'),
            'password' => trans('add_parent_validation.Password'),
            'gender_id' => trans('add_parent_validation.gender_id'),
            'nationalitie_id' => trans('add_parent_validation.nationalitie_id'),
            'blood_id' => trans('add_parent_validation.blood_id'),
            'Date_Birth' => trans('add_parent_validation.Date_Birth'),
            'section_id' => trans('add_parent_validation.section_id'),
            'parent_id' => trans('add_parent_validation.parent_id'),
            'academic_year' => trans('add_parent_validation.academic_year'),
        ];
    }
}
