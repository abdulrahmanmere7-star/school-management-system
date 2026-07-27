<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTeachers extends FormRequest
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
        $id = $this->id ?? null;

        return [
            'Email' => [
                'required',
                'email',
                Rule::unique('teachers', 'email')->ignore($id),
            ],
            'Password' => $this->isMethod('post') ? ['required', 'string'] : ['nullable', 'string'],
            'Name_ar' => ['required', 'regex:/^[\p{Arabic}\s]+$/u'],
            'Name_en' => ['required', 'regex:/^[A-Za-z\s]+$/'],
            'Specialization_id' => ['required', 'exists:specializations,id'],
            'Gender_id' => ['required', 'exists:genders,id'],
            'Joining_Date' => ['required', 'date'],
            'Address' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'Email' => trans('add_parent_validation.Email'),
            'Password' => trans('add_parent_validation.Password'),
            'Name_ar' => trans('add_parent_validation.Name_ar'),
            'Name_en' => trans('add_parent_validation.Name_en'),
            'Specialization_id' => trans('add_parent_validation.Specialization_id'),
            'Gender_id' => trans('add_parent_validation.Gender_id'),
            'Joining_Date' => trans('add_parent_validation.joining_date'),
            'Address' => trans('add_parent_validation.Address'),
        ];
    }

    public function messages(): array
    {
        return [
            'Email.required' => trans('validation.required'),
            'Email.email' => trans('validation.email'),
            'Email.unique' => trans('validation.unique'),
            'Password.required' => trans('validation.required'),
            'Name_ar.required' => trans('validation.required'),
            'Name_ar.regex' => trans('validation.regex'),
            'Name_en.required' => trans('validation.required'),
            'Name_en.regex' => trans('validation.regex'),
            'Specialization_id.required' => trans('validation.required'),
            'Specialization_id.exists' => trans('validation.exists'),
            'Gender_id.required' => trans('validation.required'),
            'Gender_id.exists' => trans('validation.exists'),
            'Joining_Date.required' => trans('validation.required'),
            'Joining_Date.date' => trans('validation.date'),
        ];
    }
}
