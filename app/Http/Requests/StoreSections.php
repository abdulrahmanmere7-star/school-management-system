<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSections extends FormRequest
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
        return [
            'Name_Section_Ar' => ['required', 'regex:/^[\p{Arabic}\s]+$/u'],
            'Name_Section_En' => ['required', 'regex:/^[A-Za-z\s]+$/'],
            'Class_id' => 'required',
        ];
    }

    public function attributes(): array
    {
        $attributes = [
            'Name_Section_Ar' => trans('add_parent_validation.Name_Section_ar'),
            'Name_Section_En' => trans('add_parent_validation.Name_Section_en'),
            'Class_id' => trans('add_parent_validation.ClassRoomName'),

        ];

        return $attributes;
    }

    public function messages()
    {
        return [
            'Name_Section_Ar.required' => trans('Sections_trans.required_ar'),
            'Name_Section_Ar.regex' => trans('validation.regex'),
            'Name_Section_En.required' => trans('Sections_trans.required_en'),
            'Name_Section_En.regex' => trans('validation.regex'),
            'Class_id.required' => trans('Sections_trans.Class_id_required'),
        ];
    }
}
