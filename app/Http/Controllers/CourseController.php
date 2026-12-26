<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Section;
use Illuminate\Support\Str;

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

        

       return redirect()->back()->with('success','Crate section success');
    }

    public function lessonShow(Section $section) {
            return view('create-lesson', compact('section'));
    }

   public function storeLesson(Request $request, Section $section)
      {

    $data = $request->validate([
        'title' => ['required', 'string', 'max:255'],
        'content' => ['nullable', 'string'],
        'resource_url' => ['nullable', 'url:http,https', 'max:2048'],
        'pdf_path' => ['nullable', 'file', 'mimes:pdf', 'max:51200'],
    ]);


    $pdfPath = null;

    if ($request->hasFile('pdf_path')) {
        $file = $request->file('pdf_path');
        $filename = time() . '_' . Str::random(6) . '.' . $file->extension();
        $pdfPath = $file->storeAs('lessons', $filename, 'public');
    }

    $lesson = Lesson::create([
       'section_id'=> $section->id,
       'title' => $data['title'],
       'content' => $data['content'] ?? null,
       'resource_url' => $data['resource_url'] ?? null,
       'pdf_path' => $pdfPath ?? null,
    ]);
    
return redirect()->back()->with('success', 'Lesson created successfully.');
    
}


    }
