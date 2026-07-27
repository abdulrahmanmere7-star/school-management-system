<?php


namespace App\Repository;


use App\Models\Fee;
use App\Models\Fee_invoice;
use App\Models\Grade;
use App\Models\Student;
use App\Models\StudentAccount;
use Illuminate\Support\Facades\DB;

class FeeInvoicesRepository implements FeeInvoicesRepositoryInterface
{

    public function index()
    {
        $Fee_invoices = Fee_invoice::all();
        $Grades = Grade::all();
        return view('pages.Fees_Invoices.index', compact('Fee_invoices', 'Grades'));
    }

    public function show($id)
    {
        $student = Student::findorfail($id);
        $fees = Fee::where('Classroom_id', $student->Classroom_id)->get();
        return view('pages.Fees_Invoices.add', compact('student', 'fees'));
    }

    public function edit($id)
    {
        $fee_invoices = Fee_invoice::findorfail($id);
        $fees = Fee::where('Classroom_id', $fee_invoices->Classroom_id)->get();
        return view('pages.Fees_Invoices.edit', compact('fee_invoices', 'fees'));
    }

    public function store($request)
    {
        $List_Fees_inv = $request->List_Fees;

        DB::beginTransaction();
        try {

            foreach ($List_Fees_inv as $List_Fee_inv) {
                // حفظ البيانات في جدول فواتير الرسوم الدراسية
                $Fees_inv = new Fee_invoice();
                $Fees_inv->invoice_date = date('Y-m-d');
                $Fees_inv->student_id = $List_Fee_inv['student_id'];
                $Fees_inv->fee_id = $List_Fee_inv['fee_id'];
                $fee = Fee::findOrFail($List_Fee_inv['fee_id']);
                $student = Student::findOrFail($List_Fee_inv['student_id']);
                $Fees_inv->Grade_id = $student->Grade_id;
                $Fees_inv->Classroom_id = $student->Classroom_id;
                $Fees_inv->section_id = $student->section_id;
                $Fees_inv->description = $List_Fee_inv['description'];
                $Fees_inv->amount = $fee->amount;
                $Fees_inv->save();

                // حفظ البيانات في جدول حسابات الطلاب
                $StudentAccount = new StudentAccount();
                $StudentAccount->date = date('Y-m-d');
                $StudentAccount->type = 'invoice';
                $StudentAccount->fee_invoice_id = $Fees_inv->id;
                $StudentAccount->student_id = $List_Fee_inv['student_id'];
                // dd($List_Fee['amount']);
                $StudentAccount->Debit = $fee->amount;
                $StudentAccount->credit = 0.00;
                $StudentAccount->description = $List_Fee_inv['description'];
                $StudentAccount->save();
            }
            DB::commit();

            toastr()->success(trans('messages.success'));
            return redirect()->route('Fees_Invoices.index');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update($request)
    {
        DB::beginTransaction();
        try {
            // تعديل البيانات في جدول فواتير الرسوم الدراسية
            $Fees = Fee_invoice::findorfail($request->id);
            $Fees->fee_id = $request->fee_id;
            $fee = Fee::findOrFail($request->fee_id);

            $Fees->amount = $fee->amount;
            $Fees->description = $request->description;
            $Fees->save();

            // تعديل البيانات في جدول حسابات الطلاب
            $StudentAccount = StudentAccount::where('fee_invoice_id', $request->id)->first();
            $StudentAccount->Debit = $request->amount;
            $StudentAccount->description = $request->description;
            $StudentAccount->save();
            DB::commit();

            toastr()->success(trans('messages.Update'));
            return redirect()->route('Fees_Invoices.index');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($request)
    {
        try {
            Fee_invoice::destroy($request->id);
            toastr()->error(trans('messages.Delete'));
            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
