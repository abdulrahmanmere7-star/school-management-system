<?php


namespace App\Repository;


use App\Models\Grade;
use App\Models\Student;

class StudentGraduatedRepository implements StudentGraduatedRepositoryInterface
{

    public function index()
    {

        $students = Student::onlyTrashed()->get();
        return view('pages.Students.Graduated.index', compact('students'));
    }

    public function create()
    {
        $Grades = Grade::all();
        return view('pages.Students.Graduated.create', compact('Grades'));
    }

    public function SoftDelete($request)
    {
        $studentIds = $request->input('student_ids', []);
        $students = Student::whereIn('id', $studentIds)->get();


        if ($students->isEmpty()) {
            return redirect()->back()->with('error', trans('Students_trans.graduation_failed'));
        }

        $deletedCount = 0;

        foreach ($students as $student) {
            if ($student->delete()) {
                $deletedCount++;
            }
        }

        if ($deletedCount > 0) {
            toastr()->success(trans('Students_trans.graduation_success'));
            return redirect()->route('Graduated.index');
        }
        toastr()->error(trans('Students_trans.graduation_failed'));

        return redirect()->back();
    }

    public function ReturnData($request)
    {
        student::onlyTrashed()->where('id', $request->id)->first()->restore();
        toastr()->success(trans('messages.success'));
        return redirect()->back();
    }

    public function destroy($request)
    {
        student::onlyTrashed()->where('id', $request->id)->first()->forceDelete();
        toastr()->error(trans('messages.Delete'));
        return redirect()->back();
    }
}
