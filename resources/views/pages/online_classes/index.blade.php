@extends('layouts.master')
@section('css')
    @toastr_css
@section('title')
    {{ trans('online_classes_trans.title_page') }}
@stop
@endsection
@section('page-header')
<!-- breadcrumb -->
@section('PageTitle')
    {{ trans('online_classes_trans.title_page') }}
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
                            <a class="btn btn-success" href="{{ route('indirect.create.admin') }}">
                                {{ trans('online_classes_trans.add_online_class') }}</a>
                            <div class="table-responsive">
                                <table id="datatable" class="table  table-hover table-sm text-nowrap table-bordered p-0"
                                    data-page-length="50" style="text-align: center">
                                    <thead>
                                        <tr class="alert-success">
                                            <th>#</th>
                                            <th>{{ trans('online_classes_trans.grade') }}</th>
                                            <th>{{ trans('online_classes_trans.classroom') }}</th>
                                            <th>{{ trans('online_classes_trans.section') }}</th>
                                            <th>{{ trans('online_classes_trans.teacher') }}</th>
                                            <th>{{ trans('online_classes_trans.class_title') }} </th>
                                            <th>{{ trans('online_classes_trans.start_date_time') }}</th>
                                            <th>{{ trans('online_classes_trans.duration') }} </th>
                                            <th>{{ trans('online_classes_trans.join_url') }} </th>
                                            <th>{{ trans('online_classes_trans.operations') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($online_classes as $online_classe)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $online_classe->grade->Name }}</td>
                                                <td>{{ $online_classe->classroom->Name_Class }}</td>
                                                <td>{{ $online_classe->section->Name_Section }}</td>
                                                <td>{{ $online_classe->created_by }}</td>
                                                <td>{{ $online_classe->topic }}</td>
                                                <td>{{ $online_classe->start_at }}</td>
                                                <td>{{ $online_classe->duration }}</td>
                                                <td class="text-danger"><a href="{{ $online_classe->join_url }}"
                                                        target="_blank"> {{ trans('online_classes_trans.join_now') }}</a></td>
                                                <td>
                                                    <button type="button" class="btn btn-danger btn-sm"
                                                        data-toggle="modal"
                                                        data-target="#Delete_receipt{{ $online_classe->meeting_id }}"><i
                                                            class="fa fa-trash"></i></button>
                                                </td>
                                            </tr>
                                            @include('pages.online_classes.delete')
                                        @endforeach
                                </table>
                            </div>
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
