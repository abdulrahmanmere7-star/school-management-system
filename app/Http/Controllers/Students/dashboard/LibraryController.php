<?php

namespace App\Http\Controllers\Students\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Library;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LibraryController extends Controller
{

    public function index()
    {
        $books = Library::where('section_id', auth()->user()->section_id)->get();
        return view('pages.Students.dashboard.library.index', compact('books'));
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        //
    }


    public function show($quizze_id)
    {
    }


    public function edit($id)
    {
        //
    }


    public function update(Request $request, $id)
    {
        //
    }


    public function destroy($id)
    {
        //
    }

    public function downloadAttachment($filename)
    {
        return response()->download(public_path('attachments/books/' . $filename));
    }
}
