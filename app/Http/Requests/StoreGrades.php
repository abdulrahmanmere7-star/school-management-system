<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGrades extends FormRequest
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
      public function rules()
    {
        $id = $this->route('id') ?? $this->id ?? null;

        return [
            'Name' => [
                'required',
                'regex:/^[\p{Arabic}\s]+$/u',
                Rule::unique('grades', 'name->ar')->ignore($id),
            ],
            'Name_en' => [
                'required',
                'regex:/^[A-Za-z\s]+$/',
                Rule::unique('grades', 'name->en')->ignore($id),
            ],
        ];
    }

    public function attributes(): array
    {
        $attributes = [
            'Name' => trans('add_parent_validation.GradeName(ar)'),
            'Name_en' => trans('add_parent_validation.GradeName(en)')

        ];

        return $attributes;
    }
    public function messages()
    {
        return [
            'Name.required' => trans('validation.required'),
            'Name.regex' => trans('validation.regex'),
            'Name.unique' => trans('validation.unique'),
            'Name_en.required' => trans('validation.required'),
            'Name_en.regex' => trans('validation.regex'),
            'Name_en.unique' => trans('validation.unique'),
        ];
    }
}
