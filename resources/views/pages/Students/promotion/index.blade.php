@extends('layouts.master')
@section('css')
    @toastr_css
@section('title')
    {{ trans('Students_trans.Promotion') }}
@stop
@endsection
@section('page-header')
<!-- breadcrumb -->
@section('PageTitle')
    {{ trans('Students_trans.Promotion') }}
@stop
<!-- breadcrumb -->
@endsection
@section('content')
<!-- row -->
<div class="row">

    <div class="col-md-12 mb-30">
        <div class="card card-statistics h-100">
            <div class="card-body">

                @if (Session::has('error_promotions'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>{{ Session::get('error_promotions') }}</strong>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                <h6 style="color: red;font-family: Cairo">{{ trans('Students_trans.Old_stage_title') }}</h6><br>

                <form method="post" action="{{ route('Promotion.store') }}">

                    @csrf
                    @foreach (request()->query('student_ids', []) as $student_id)
                        <input type="hidden" name="student_ids[]" value="{{ $student_id }}">
                    @endforeach
                    <div class="form-row">
                        <div class="form-group col">
                            <label for="inputState">{{ trans('Students_trans.Grade') }}</label>
                            <select class="custom-select mr-sm-2" name="Grade_id" disabled>

                                <option selected disabled>{{ trans('Students_trans.Choose') }}...</option>
                                @foreach ($Grades as $Grade)
                                    <option value="{{ $Grade->id }}"
                                        @if (isset($fromGrade) && $fromGrade->id == $Grade->id) selected @endif>
                                        {{ $Grade->Name }}</option>
                                @endforeach
                            </select>
                            @if (isset($fromGrade))
                                <input type="hidden" name="Grade_id" value="{{ $fromGrade->id }}">
                            @endif
                        </div>
                        <div class="form-group col">
                            <label for="Classroom_id">{{ trans('Students_trans.classrooms') }} : <span
                                    class="text-danger">*</span></label>
                            <select class="custom-select mr-sm-2" name="Classroom_id" disabled>
                                @if (isset($fromClassroom))
                                    <option selected value="{{ $fromClassroom->id }}">
                                        {{ $fromClassroom->Name_Class }}</option>
                                @else
                                    <option selected disabled>{{ trans('Parent_trans.Choose') }}...</option>
                                @endif
                            </select>
                            @if (isset($fromClassroom))
                                <input type="hidden" name="Classroom_id" value="{{ $fromClassroom->id }}">
                            @endif
                        </div>

                        <div class="form-group col">
                            <label for="section_id">{{ trans('Students_trans.section') }} : </label>
                            <select class="custom-select mr-sm-2" name="section_id" disabled>
                                @if (isset($fromSection))
                                    <option selected value="{{ $fromSection->id }}">
                                        {{ $fromSection->Name_Section }}</option>
                                @else
                                    <option selected disabled>{{ trans('Parent_trans.Choose') }}...</option>
                                @endif
                            </select>
                            @if (isset($fromSection))
                                <input type="hidden" name="section_id" value="{{ $fromSection->id }}">
                            @endif
                        </div>
                        <div class="form-group col">
                            <label for="from_academic_year">{{ trans('Students_trans.academic_year') }} :</label>
                            <select disabled class="custom-select mr-sm-2" name="from_academic_year" id="">
                                <option selected class="" value="{{ $fromAcademicYear ?? '' }}" disabled>
                                    {{ $fromAcademicYear }}</option>

                            </select>
                            <input type="hidden" name="from_academic_year" value="{{ $fromAcademicYear ?? '' }}">
                        </div>
                    </div>
                    <br>
                    <h6 style="color: green;font-family: Cairo">{{ trans('Students_trans.New_stage_title') }}</h6><br>

                    <div class="form-row">
                        <div class="form-group col">
                            <label for="inputState">{{ trans('Students_trans.Grade') }}</label>
                            <select class="custom-select mr-sm-2" name="Grade_id_new">
                                <option selected disabled>{{ trans('Parent_trans.Choose') }}...</option>
                                @foreach ($Grades as $Grade)
                                    <option value="{{ $Grade->id }}">{{ $Grade->Name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col">
                            <label for="Classroom_id">{{ trans('Students_trans.classrooms') }}: <span
                                    class="text-danger">*</span></label>
                            <select class="custom-select mr-sm-2" name="Classroom_id_new">

                            </select>
                        </div>
                        <div class="form-group col">
                            <label for="section_id">{{ trans('Students_trans.section') }} :</label>
                            <select class="custom-select mr-sm-2" name="section_id_new">

                            </select>
                        </div>

                        <div class="form-group col">
                            <label for="to_academic_year">{{ trans('Students_trans.academic_year') }} :</label>
                            <select class="custom-select mr-sm-2" name="to_academic_year">
                                <option selected disabled>{{ trans('Students_trans.Choose') }}...</option>
                                <option value="{{ date('Y') }}">{{ date('Y') }}</option>
                                <option value="{{ date('Y', strtotime('+1 year')) }}">
                                    {{ date('Y', strtotime('+1 year')) }}</option>
                            </select>
                        </div>
                    </div>
                    <br>
                    <button type="submit" class="btn btn-success">{{ trans('Students_trans.submit') }}</button>
                </form>

            </div>
        </div>
    </div>

</div>
<!-- row closed -->
@endsection
@section('js')

@toastr_js
@toastr_render


@endsection
