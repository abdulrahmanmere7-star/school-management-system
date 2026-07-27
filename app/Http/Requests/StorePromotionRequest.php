<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePromotionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {


        return [
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['exists:students,id'],
            'section_id' => ['required', 'exists:sections,id'],
            'section_id_new' => ['required', 'exists:sections,id'],
            'Grade_id' => ['required', 'exists:Grades,id'],
            'Classroom_id' => ['required', 'exists:Classrooms,id'],
            'Grade_id_new' => ['required', 'exists:Grades,id'],
            'Classroom_id_new' => ['required', 'exists:Classrooms,id'],
            'from_academic_year' => ['required', 'string'],
            'to_academic_year' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {

        return [
            'student_ids.required' => trans('validation.required'),
            'student_ids.min' => trans('validation.min.array'),
            'student_ids.*.exists' => trans('validation.exists'),
            'section_id.required' => trans('validation.required'),
            'section_id.exists' => trans('validation.exists'),
            'section_id_new.required' => trans('validation.required'),
            'section_id_new.exists' => trans('validation.exists'),
            'Grade_id.required' => trans('validation.required'),
            'Grade_id.exists' => trans('validation.exists'),
            'Classroom_id.required' => trans('validation.required'),
            'Classroom_id.exists' => trans('validation.exists'),
            'Grade_id_new.required' => trans('validation.required'),
            'Grade_id_new.exists' => trans('validation.exists'),
            'Classroom_id_new.required' => trans('validation.required'),
            'Classroom_id_new.exists' => trans('validation.exists'),
            'from_academic_year.required' => trans('validation.required'),
            'to_academic_year.required' => trans('validation.required'),
        ];
    }

    public function attributes(): array
    {
        return [
            'student_ids' => trans('Students_trans.name'),
            'section_id' => trans('Students_trans.section'),
            'section_id_new' => trans('Students_trans.section'),
            'Grade_id' => trans('add_parent_validation.Grade_id'),
            'Classroom_id' => trans('add_parent_validation.Classroom_id'),
            'Grade_id_new' => trans('add_parent_validation.Grade_id'),
            'Classroom_id_new' => trans('add_parent_validation.Classroom_id'),
            'from_academic_year' => trans('Students_trans.academic_year'),
            'to_academic_year' => trans('Students_trans.academic_year'),
        ];

    }
}
