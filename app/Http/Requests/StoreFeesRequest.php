<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFeesRequest extends FormRequest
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
        return [
            'title_ar' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'Grade_id' => ['required', 'exists:Grades,id'],
            'Classroom_id' => ['required', 'exists:Classrooms,id'],
            'year' => ['required', 'numeric', 'digits:4'],
            'description' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'title_ar.required' => trans('validation.required'),
            'title_en.required' => trans('validation.required'),
            'amount.required' => trans('validation.required'),
            'amount.numeric' => trans('validation.numeric'),
            'Grade_id.required' => trans('validation.required'),
            'Classroom_id.required' => trans('validation.required'),
            'year.required' => trans('validation.required'),
            'year.numeric' => trans('validation.numeric'),
            'year.digits' => trans('validation.digits'),
        ];
    }

    public function attributes(): array
    {
        return [
            'title_ar' => trans('Fees_trans.title_ar'),
            'title_en' => trans('Fees_trans.title_en'),
            'amount' => trans('Fees_trans.amount'),
            'Grade_id' => trans('Fees_trans.grade'),
            'Classroom_id' => trans('Fees_trans.classroom'),
            'year' => trans('Fees_trans.academic_year'),
            'description' => trans('Fees_trans.description'),
        ];
    }
}
