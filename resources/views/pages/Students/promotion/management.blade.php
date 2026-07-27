@extends('layouts.master')
@section('css')
    @toastr_css
@section('title')
    {{ trans('main_trans.list_students') }}
@stop
@endsection
@section('page-header')
<!-- breadcrumb -->
@section('PageTitle')
    {{ trans('main_trans.list_students') }}
@stop
<!-- breadcrumb -->
@endsection
@section('content')
<!-- row -->
<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics h-100">
            <div class="card-body">
                <div class="col-xl-12 mb-30">
                    <div class="card card-statistics h-100">
                        <div class="card-body">

                            {{-- <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#Delete_all">
                                {{ trans('Students_trans.undo_all') }}
                            </button> --}}
                            <br><br>

                            @forelse ($promotions as $operationCreatedAt => $promotionGroup)
                                <div class="mb-4">
                                    {{-- d-flex justify-content-between align-items-center mb-2 --}}
                                    <div class="">
                                        <button type="button" class="btn alert-success btn-sm mr-2">
                                            <strong>{{ trans('Students_trans.operation_at') }}:
                                                {{ $operationCreatedAt }}</strong>

                                        </button>
                                        <button type="button" class="btn alert-danger btn-sm" data-toggle="modal"
                                            data-target="#DeleteModal{{$operationCreatedAt}}">
                                            <strong>{{ trans('Students_trans.undo_operation') }}</strong>
                                        </button>
                                    </div><br>

                                    <div class="table-responsive">
                                        <table class="table table-hover table-sm text-nowrap table-bordered p-0 text-nowrap"
                                            data-page-length="50" style="text-align: center">
                                            <thead>
                                                <tr>
                                                    <th class="alert-info">#</th>
                                                    <th class="alert-info">{{ trans('Students_trans.name') }}</th>
                                                    <th class="alert-danger">
                                                        {{ trans('Students_trans.previous_grade') }}</th>
                                                    <th class="alert-danger">
                                                        {{ trans('Students_trans.previous_academic_year') }}</th>
                                                    <th class="alert-danger">
                                                        {{ trans('Students_trans.previous_classroom') }}</th>
                                                    <th class="alert-danger">
                                                        {{ trans('Students_trans.previous_section') }}</th>
                                                    <th class="alert-success">
                                                        {{ trans('Students_trans.current_grade') }}</th>
                                                    <th class="alert-success">
                                                        {{ trans('Students_trans.current_academic_year') }}</th>
                                                    <th class="alert-success">
                                                        {{ trans('Students_trans.current_classroom') }}</th>
                                                    <th class="alert-success">
                                                        {{ trans('Students_trans.current_section') }}</th>
                                                    <th>{{ trans('Students_trans.Processes') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($promotionGroup as $promotion)
                                                    <tr>
                                                        <td>{{ $loop->index + 1 }}</td>
                                                        <td>{{ $promotion->student->name }}</td>
                                                        <td>{{ $promotion->f_grade->Name }}</td>
                                                        <td>{{ $promotion->academic_year }}</td>
                                                        <td>{{ $promotion->f_classroom->Name_Class }}
                                                        </td>
                                                        <td>{{ $promotion->f_section->Name_Section }}</td>
                                                        <td>{{ $promotion->t_grade->Name }}</td>
                                                        <td>{{ $promotion->academic_year_new }}</td>
                                                        <td>{{ $promotion->t_classroom->Name_Class }}
                                                        </td>
                                                        <td>{{ $promotion->t_section->Name_Section   }}</td>
                                                        <td>
                                                            <button type="button" class="btn btn-outline-danger"
                                                                data-toggle="modal"
                                                                data-target="#DeleteOne{{ $promotion->id }}">{{ trans('Students_trans.return') }}</button>
                                                        </td>
                                                    </tr>
                                                    @include('pages.Students.promotion.DeleteOne')
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                @include('pages.Students.promotion.DeleteModal')
                            @empty
                                <div class="alert alert-info">{{ trans('Students_trans.no_promotions') }}</div>
                            @endforelse
                        </div>
                    </div>
                </div>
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
