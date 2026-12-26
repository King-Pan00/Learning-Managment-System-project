@extends('layouts.app')

@section('title', 'Instructors')

@section('content')

    <div class="ml-70 min-h-full bg-gray-50 p-8">
        <div class="mx-auto max-w-3xl space-y-6">

            <div>
                <a href="{{ route('course') }}" class="text-sm text-blue-600 hover:underline">← Back to courses</a>
                <h1 class="mt-2 text-3xl font-bold text-gray-800">{{ $course->title }}</h1>
            </div>

            @if (session('success'))
                <div class="rounded-lg bg-green-100 p-3 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('create-section', $course) }}" method="POST"
                  class="rounded-xl bg-white p-5 shadow">
                @csrf

                <label for="title" class="mb-2 block font-medium text-gray-700">New section</label>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <input type="text" name="title" id="title" value="{{ old('title') }}"
                           placeholder="e.g. Introduction" required
                           class="flex-1 rounded-lg border border-gray-300 px-4 py-2 text-gray-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">

                    <button type="submit"
                            class="rounded-lg bg-blue-600 px-5 py-2 font-medium text-white hover:bg-blue-700">
                        + Add section
                    </button>
                </div>

                @error('title')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </form>

            @foreach ($course->sections as $section)
                <div class="rounded-xl bg-white p-5 shadow space-y-4">
                    <div class="flex items-center justify-between">
                        <p class="font-semibold text-gray-800">{{ $loop->iteration }}. {{ $section->title }}</p>

                        <a href="{{ route('lesson-show', $section) }}"
                           class="rounded-lg bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700">
                            + Add Lesson
                        </a>
                    </div>

                    @if ($section->lessons->isEmpty())
                        <p class="text-sm text-gray-400">No lessons in this section yet.</p>
                    @else
                        <ul class="divide-y divide-gray-100 rounded-lg border border-gray-200">
                            @foreach ($section->lessons as $lesson)
                                <li class="flex flex-wrap items-center justify-between gap-3 p-3">
                                    <p class="text-sm font-medium text-gray-700">
                                        {{ $loop->iteration }}. {{ $lesson->title }} . {{ $lesson->content}}
                                    </p>

                                    <div class="flex items-center gap-2">
                                        @if ($lesson->resource_url)
                                            <a href="{{ $lesson->resource_url }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="rounded-md border border-gray-300 px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-100">
                                                Resource Link
                                            </a>
                                        @endif

                                        @if ($lesson->pdf_path)
                                            <a href="{{ asset('storage/' . $lesson->pdf_path) }}"
                                               target="_blank"
                                               class="rounded-md bg-emerald-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-emerald-700">
                                                Open PDF
                                            </a>
                                        @endif

                                        <a href="#"
                                           class="rounded-md border border-blue-300 px-2.5 py-1 text-xs font-medium text-blue-700 hover:bg-blue-50">
                                            Edit
                                        </a>

                                        <form action="#"
                                              method="POST"
                                              onsubmit="return confirm('Delete this lesson?');"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-md border border-red-300 px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-50">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endforeach

        </div>
    </div>

@endsection
