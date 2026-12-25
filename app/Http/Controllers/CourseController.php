<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Section;

class CourseController extends Controller
{
    public function create()
    {
       

        return view('create-course');
    }

    public function store(Request $request)
    {
        // Validate user input
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $course = Course::create([
            'title' =>$data['title'],
            'description' => $data['description'],
            'status' => $data['status'],

        ]);

        return redirect()->back()->with('success', 'Course create successful');
    }

    public function show(Course $course) {
        $course->load('sections');

        return view('course-show', compact('course'));
    }
 
    public function storeSection(Request $request, Course $course) {
        $date = $request->validate([
            'title' => ['required', 'string', 'max:225'],
            
        ]);

       
        $section = Section::create([
            'course_id' => $course->id,
            'title' => $date['title'],

        ]);

        dd($section);

        // return redirect()->back()->with('success','Crate section success');
    }
}