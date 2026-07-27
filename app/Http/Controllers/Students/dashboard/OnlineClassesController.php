<?php

namespace App\Http\Controllers\Students\dashboard;

use App\Http\Controllers\Controller;
use App\Models\online_classe;
use App\Models\Student;
use Illuminate\Http\Request;


class OnlineClassesController extends Controller {
    public function index (Request $request) {
        $online_classes = online_classe::where('section_id',auth()->user()->section_id)->get();
        return view('pages.Students.dashboard.online_classes.index', compact('online_classes'));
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

}
