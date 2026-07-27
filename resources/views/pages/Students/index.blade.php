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
                            <a href="{{ route('Students.create') }}" class="btn btn-success btn-sm" role="button"
                                aria-pressed="true">{{ trans('main_trans.add_student') }}</a> <br><br>
                            <button id="promotion-btn" type="button" class="btn btn-success btn-sm mr-2"
                                data-route="{{ route('Promotion.index') }}">
                                {{ trans('Students_trans.Promotion') }}</button> <br><br>
                            <button id="graduate-btn" type="button" class="btn btn-success btn-sm mr-"
                                data-route="{{ route('Graduated.softDelete') }}">
                                {{ trans('Students_trans.Graduate') }}</button><br><br>
                            <br><br>
                            <div class="table-responsive">
                                <table id="datatable" class="table  table-hover table-sm text-nowrap table-bordered p-0"
                                    data-page-length="50" style="text-align: center">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th></th>
                                            <th>{{ trans('Students_trans.name') }}</th>
                                            <th>{{ trans('Students_trans.email') }}</th>
                                            <th>{{ trans('Students_trans.gender') }}</th>
                                            <th>{{ trans('Students_trans.Grade') }}</th>
                                            <th>{{ trans('Students_trans.classrooms') }}</th>
                                            <th>{{ trans('Students_trans.section') }}</th>
                                            <th>{{ trans('Students_trans.Processes') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($students as $student)
                                            <tr>

                                                <td>
                                                    <input type="checkbox" class="boxSection{{ $student->section_id }}"
                                                        name="student_ids[]" value="{{ $student->id }}"
                                                        data-from-grade="{{ $student->Grade_id }}"
                                                        data-from-classroom="{{ $student->Classroom_id }}"
                                                        data-from-section="{{ $student->section_id }}"
                                                        data-from-academic-year="{{ $student->academic_year }}" />
                                                </td>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $student->name }}</td>
                                                <td>{{ $student->email }}</td>
                                                <td>{{ $student->gender->Name }}</td>
                                                <td>{{ $student->grade->Name }}</td>
                                                <td>{{ $student->classroom->Name_Class }}</td>
                                                <td>{{ $student->section->Name_Section }}</td>
                                                <td>
                                                    <div class="dropdown show">
                                                        <a class="btn btn-success btn-sm dropdown-toggle" href="#"
                                                            role="button" id="dropdownMenuLink" data-toggle="dropdown"
                                                            aria-haspopup="true" aria-expanded="false">
                                                            {{ trans('Students_trans.Processes') }}
                                                        </a>
                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                            <a class="dropdown-item"
                                                                href="{{ route('Students.show', $student->id) }}"><i
                                                                    style="color: #ffc107"
                                                                    class="far fa-eye "></i>&nbsp; {{ trans('Students_trans.view_student') }}</a>
                                                            <a class="dropdown-item"
                                                                href="{{ route('Students.edit', $student->id) }}"><i
                                                                    style="color:green" class="fa fa-edit"></i>&nbsp;
                                                                {{ trans('Students_trans.edit_student') }}</a>
                                                            <a class="dropdown-item"
                                                                href="{{ route('Fees_Invoices.show', $student->id) }}"><i
                                                                    style="color: #0000cc"
                                                                    class="fa fa-edit"></i>&nbsp;{{ trans('Students_trans.add_fees_invoice') }}</a>
                                                            <a class="dropdown-item"
                                                                href="{{ route('receipt_students.show', $student->id) }}"><i
                                                                    style="color: #9dc8e2"
                                                                    class="fas fa-money-bill-alt"></i>&nbsp; {{ trans('Students_trans.receipt_voucher') }}</a>
                                                            <a class="dropdown-item"
                                                                href="{{ route('ProcessingFee.show', $student->id) }}"><i
                                                                    style="color: #9dc8e2"
                                                                    class="fas fa-money-bill-alt"></i>&nbsp; {{ trans('Students_trans.processing_fee') }}</a>
                                                            <a class="dropdown-item"
                                                                href="{{ route('Payment_students.show', $student->id) }}"><i
                                                                    style="color:goldenrod"
                                                                    class="fas fa-donate"></i>&nbsp; {{ trans('Students_trans.payment_voucher') }}</a>
                                                            <a class="dropdown-item"
                                                                data-target="#Delete_Student{{ $student->id }}"
                                                                data-toggle="modal"
                                                                href="#Delete_Student{{ $student->id }}"><i
                                                                    style="color: red" class="fa fa-trash"></i>&nbsp;
                                                                {{ trans('Students_trans.delete_student_data') }}</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            @include('pages.Students.Delete')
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

<script>
    document.addEventListener('DOMContentLoaded', function() {

        var promotionButton = document.getElementById('promotion-btn');
        var graduateButton = document.getElementById('graduate-btn');

        if (promotionButton) {
            promotionButton.addEventListener('click', function(event) {
                event.preventDefault();

                var checked = document.querySelectorAll('input[name="student_ids[]"]:checked');
                if (checked.length === 0) {
                    toastr.warning('{{ trans('Students_trans.No_selected_students') }}');
                    return;

                }

                var selectedIds = [];
                var fromGrade = checked[0].dataset.fromGrade || '';
                var fromClassroom = checked[0].dataset.fromClassroom || '';
                var fromSection = checked[0].dataset.fromSection || '';

                checked.forEach(function(checkbox) {
                    selectedIds.push(checkbox.value);
                });

                var url = new URL(promotionButton.dataset.route, window.location.origin);
                selectedIds.forEach(function(id) {
                    url.searchParams.append('student_ids[]', id);
                });
                if (fromGrade) {
                    url.searchParams.set('from_grade', fromGrade);
                }
                if (fromClassroom) {
                    url.searchParams.set('from_classroom', fromClassroom);
                }
                if (fromSection) {
                    url.searchParams.set('from_section', fromSection);
                }
                var fromAcademicYear = checked[0].dataset.fromAcademicYear || '';
                if (fromAcademicYear) {
                    url.searchParams.set('from_academic_year', fromAcademicYear);
                }
                console.log(url) ;

                window.location.href = url.toString();
            });
        }

        if (graduateButton) {
            graduateButton.addEventListener('click', function(event) {
                event.preventDefault();

                var checked = document.querySelectorAll('input[name="student_ids[]"]:checked');
                if (checked.length === 0) {
                    toastr.warning('{{ trans('Students_trans.No_selected_students_to_graduate') }}');
                    return;
                }

                var form = document.createElement('form');
                form.method = 'POST';
                form.action = graduateButton.dataset.route;

                var csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                form.appendChild(csrfInput);
                checked.forEach(function(checkbox) {

                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'student_ids[]';
                    input.value = checkbox.value;
                    form.appendChild(input);
                });

                document.body.appendChild(form);
                form.submit();
            });
        }
    });
</script>
@endsection
