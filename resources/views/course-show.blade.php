@extends('layouts.app');

@section('title','Instructors');

@section('content')

     <div class="ml-70  h-full">
            <h1>{{ $course->title }}</h1>


            @foreach ($course->sections as $section)
                <p>{{ $section->title }}</p>
            @endforeach

            <form action="{{ route('create-section', $course) }}" method="POST">
                @csrf
                <label for="">Title</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" required>


            <button class="submit">Add Section</button>
            </form>

     </div>


@endsection