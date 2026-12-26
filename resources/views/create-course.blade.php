```blade
@extends('layouts.app')

@section('title', 'Create Course')

@section('content')

<div class="ml-80">

    <div class="mb-8">
        <h1 class="text-2xl font-bold">Create New Course</h1>
        <p class="text-gray-500 mt-1">
            Create a new learning course for your students.
        </p>
    </div>

    <div class="card bg-base-100 shadow-md max-w-3xl">
        <div class="card-body">
             @if (session('success'))
              <div id="success-alert" class="mb-4 flex items-center justify-between rounded-lg border border-green-300 bg-green-50 p-4 text-sm text-green-800 shadow-xs transition-opacity duration-500" role="alert">
                  <div class="flex items-center gap-2.5">
                      <svg class="h-5 w-5 shrink-0 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                      </svg>
                      <span class="font-medium">{{ session('success') }}</span>
                  </div>

                  <button type="button" onclick="document.getElementById('success-alert').remove()" class="ml-4 rounded-md p-1 text-green-600 hover:bg-green-100 hover:text-green-900">
                      ✕
                  </button>
              </div>

              <script>
                  setTimeout(() => {
                      const alert = document.getElementById('success-alert');
                      if (alert) {
                          alert.classList.add('opacity-0'); // Smooth fade-out
                          setTimeout(() => alert.remove(), 500); // Remove from page after fade
                      }
                  }, 30000); // 30000 milliseconds = 30 seconds
              </script>
          @endif

            <h2 class="text-lg font-semibold mb-4">
                Course Information
            </h2>


        <form action="{{ route('store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="label font-medium mb-1">
                    Course Title
                </label>
                <input
                    type="text"
                    name="title"
                    placeholder="Enter course title"
                    class="input input-bordered w-full"
                />
            </div>

            <div class="mb-5">
                <label class="label font-medium mb-1">
                    Course Description
                </label>
                <textarea
                    name="description"
                    placeholder="Describe your course..."
                    class="textarea textarea-bordered w-full"
                    rows="5"
                ></textarea>
            </div>

            <div class="mb-5">
                <label class="label font-medium mb-1">
                    Course Status
                </label>
                <select name="status" class="select select-bordered w-full">
                    <option value="" disabled selected>Select status</option>
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                </select>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <button type="reset" class="btn btn-ghost">
                    Cancel
                </button>

                <button type="submit" class="btn btn-primary">
                    Create Course
                </button>
            </div>
        </form>



        </div>
    </div>

    

</div>

@endsection