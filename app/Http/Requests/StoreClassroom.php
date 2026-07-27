<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreClassroom extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function rules()
    {
        $id = $this->route('id') ?? $this->id ?? null;

        return [
            'List_Classes.*.Name' => [
                'required',
                'regex:/^[\p{Arabic}\s]+$/u',
                Rule::unique('classrooms' , 'Name_Class')->ignore($id),
            ],
            'List_Classes.*.Name_en' => [
                'required',
                'regex:/^[A-Za-z\s]+$/',
                Rule::unique('classrooms' , 'Name_Class')->ignore($id),
            ],
        ];
    }



    public function attributes(): array
    {
        $attributes = [
            'List_Classes.*.Name' => trans('add_parent_validation.ClassRoomName(ar)') ,
            'List_Classes.*.Name_en' => trans('add_parent_validation.ClassRoomName(en)')

        ];

        return $attributes;
    }

    public function messages()
    {
        return [
            'List_Classes.*.Name.required' => trans('validation.required'),
            'List_Classes.*.Name.regex' => trans('validation.regex'),
            'List_Classes.*.Name.unique' => trans('validation.unique'),
            'List_Classes.*.Name_en.required' => trans('validation.required'),
            'List_Classes.*.Name_en.regex' => trans('validation.regex'),
            'List_Classes.*.Name_en.unique' => trans('validation.unique'),
        ];
    }
}
