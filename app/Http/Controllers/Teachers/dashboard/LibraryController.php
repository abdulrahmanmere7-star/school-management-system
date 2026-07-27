<?php

namespace App\Http\Controllers\Teachers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Library;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LibraryController extends Controller
{

    public function index()
    {
        
        $books = Library::where('teacher_id', auth()->user()->id)->get();
        return view('pages.Teachers.dashboard.library.index', compact('books'));
    }


    public function create()
    {
        $grades = Grade::all();
        return view('pages.Teachers.dashboard.library.create', compact('grades'));
    }

    public function store(Request $request)
    {
        try {
            $books = new Library();
            $books->title = $request->title;
            $books->file_name =  $request->file('file_name')->getClientOriginalName();
            $books->Grade_id = $request->Grade_id;
            $books->classroom_id = $request->Classroom_id;
            $books->section_id = $request->section_id;
            $books->teacher_id = auth()->id();
            $books->save();
            $request->file('file_name')->storeAs('attachments/books', $books->file_name, 'upload_attachments');
            toastr()->success(trans('messages.success'));
            return redirect()->route('library_te.index');
        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $grades = Grade::all();
        $book = library::findorFail($id);
        return view('pages.Teachers.dashboard.library.edit', compact('book', 'grades'));
    }

    public function update(Request $request)
    {
        try {
            $book = library::findorFail($request->id);

            if ($request->hasfile('file_name')) {

                Storage::disk('upload_attachments')->delete('attachments/books/' . $book->file_name);
                $book->title = $request->title;
                $request->file('file_name')->storeAs('attachments/books', $request->file('file_name')->getClientOriginalName(), 'upload_attachments');

                $file_name_new = $request->file('file_name')->getClientOriginalName();
                $book->file_name = $book->file_name !== $file_name_new ? $file_name_new : $book->file_name;
            }
            $book->title = $request->title;

            $book->Grade_id = $request->Grade_id;
            $book->classroom_id = $request->Classroom_id;
            $book->section_id = $request->section_id;
            $book->teacher_id = auth()->id();
            $book->save();
            toastr()->success(trans('messages.Update'));
            return redirect()->route('library_te.index');
        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => $e->getMessage()]);
        }
    }

    public function destroy(Request $request)
    {
        Storage::disk('upload_attachments')->delete('attachments/books/' . $request->file_name);

        library::destroy($request->id);
        toastr()->error(trans('messages.Delete'));
        return redirect()->route('library_te.index');
    }

    public function downloadAttachment($filename)
    {
        return response()->download(public_path('attachments/books/' . $filename));
    }
}
