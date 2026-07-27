<?php

namespace App\Http\Controllers\Students;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePromotionRequest;
use App\Models\Classroom;
use App\Models\Grade;
use App\Models\promotion;
use App\Models\Section;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PromotionController extends Controller
{
    public function index(Request $request)
    {
        $Grades = Grade::all();
        $fromGrade = $request->query('from_grade') ? Grade::find($request->query('from_grade')) : null;
        $fromClassroom = $request->query('from_classroom') ? Classroom::find($request->query('from_classroom')) : null;
        $fromSection = $request->query('from_section') ? Section::find($request->query('from_section')) : null;
        $fromAcademicYear = $request->query('from_academic_year');

        return view('pages.Students.promotion.index', compact('Grades', 'fromGrade', 'fromClassroom', 'fromSection', 'fromAcademicYear'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $promotions = promotion::orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($promotion) {
                return $promotion->created_at->format('Y-m-d || H:i:s');
            });

        return view('pages.Students.promotion.management', compact('promotions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {


        $studentIds = $request->input('student_ids');
        $oldSectionId = $request->input('section_id');
        $newSectionId = $request->input('section_id_new');
        $oldAcademicYear = $request->input('from_academic_year');
        $newAcademicYear = $request->input('to_academic_year');
        if ($oldSectionId == $newSectionId && $oldAcademicYear === $newAcademicYear) {
            toastr()->error(trans('Students_trans.promotion_no_change'));

            return redirect()->route('Promotion.index', [
                'student_ids' => $studentIds,
                'from_grade' => $request->input('Grade_id'),
                'from_classroom' => $request->input('Classroom_id'),
                'from_section' => $oldSectionId,
                'from_academic_year' => $oldAcademicYear,
            ]);
        }

        DB::beginTransaction();

        try {
            $students = Student::whereIn('id', $studentIds)->get();
            foreach ($students as $student) {
                $student->section_id = $newSectionId;
                $student->Grade_id = $request->Grade_id_new;
                $student->Classroom_id = $request->Classroom_id_new;
                $student->academic_year = $newAcademicYear;
                $student->save();

                promotion::create([
                    'student_id' => $student->id,
                    'from_grade' => $request->input('Grade_id'),
                    'from_Classroom' => $request->input('Classroom_id'),
                    'from_section' => $request->input('section_id'),
                    'to_grade' => $request->input('Grade_id_new'),
                    'to_Classroom' => $request->input('Classroom_id_new'),
                    'to_section' => $newSectionId,
                    'academic_year' => $oldAcademicYear,
                    'academic_year_new' => $newAcademicYear,
                ]);
            }

            DB::commit();

            toastr()->success(trans('messages.success'));
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }


    public function destroy(string $id)
    {
        //
    }
    /**
     * Remove the specified resource from storage.
     */
    public function roll_back(Request $request)
    {
        DB::beginTransaction();
        try {
            $promotionDate = $request->input('promotion_date');
            if ($promotionDate) {
                $promotionDate = str_replace(' || ', ' ', $promotionDate);
            }
            $query = Promotion::where('created_at', $promotionDate);
            $promotions = $query->get();
            // $query = Promotion::whereIn('student_id', $request->input('student_ids'));
            // if ($promotionDate) {
            // }

            // $promotions = $query->get();
            // if ($promotions->isEmpty()) {
            //     return redirect()->back()->with('error', trans('Students_trans.promotion_rollback_failed'));
            // }
            foreach ($promotions as $promotion) {
                $student = Student::where('id', $promotion->student_id)->where('section_id', $promotion->to_section)->where('academic_year', $promotion->academic_year_new)->firstOrFail();

                if ($student) {
                    $student->section_id = $promotion->from_section;
                    $student->Grade_id = $promotion->from_grade;
                    $student->Classroom_id = $promotion->from_Classroom;
                    $student->academic_year = $promotion->academic_year;
                    $student->saveOrFail();
                }
            }

            $query->delete();

            DB::commit();
            toastr()->success(trans('Students_trans.promotion_rollback_success'));
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            toastr()->error(trans('Students_trans.promotion_rollback_failed'));

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function roll_back_one(Request $request)
    {
        DB::beginTransaction();
        try {
            $promotion = Promotion::findOrFail($request->promotion_id);
            $student = Student::where('id', $promotion->student_id)->where('section_id', $promotion->to_section)->where('academic_year', $promotion->academic_year_new)->firstOrFail();
            if ($student) {
                $student->section_id = $promotion->from_section;
                $student->Grade_id = $promotion->from_grade;
                $student->Classroom_id = $promotion->from_Classroom;
                $student->academic_year = $promotion->academic_year;
                $student->save();
            }
            $promotion->delete();
            DB::commit();
            toastr()->success(trans('Students_trans.promotion_rollback_success'));
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            toastr()->error(trans('Students_trans.promotion_rollback_failed'));

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
