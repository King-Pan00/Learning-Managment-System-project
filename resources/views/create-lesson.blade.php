@extends('layouts.app')

@section('title', 'Add Lesson')

@section('content')

      

    <div class="ml-60 p-8">
      <div>
          <h1 class="text-2xl font-bold">Add lesson to {{ $section->title }}</h1> 
  

          <form action="{{ route('create-lesson', ['section' => $section->id]) }}" method="POST" enctype="multipart/form-data" class="card card-border bg-base-100">
                @csrf
            <div class="card-body gap-5">
              <div class="grid gap-5 sm:grid-cols-2">
                <div>
                  <label class="label mb-2" >Title</label><br>
                  <input class="input w-100" name="title" />
                </div>
              </div>
              <div>
                <label class="label mb-2" for="description">Content</label><br>
                <textarea
                  rows="5"
                  class="textarea w-100"
                  placeholder="Write a short description..."
                  id="description"
                  name="content"
                ></textarea>
              </div>
               <div class="grid gap-5 sm:grid-cols-2">
                <div>
                  <label class="label mb-2" >Resource_url</label><br>
                  <input class="input w-100" name="resource_url" />
                </div>
              </div>
               <div class="grid gap-5 sm:grid-cols-2">
                <div>
                  <label class="label mb-2" >Pdf_Path</label><br>
                  <input type="file" class="input w-100" name="pdf_path" />
                </div>
              </div>

            </div>
               <div>
                 <button type="submit"
                            class="rounded-lg bg-blue-600 px-5 py-2 font-medium text-white hover:bg-blue-700">
                         Add lesson
                    </button>
               </div>
          </form>
      </div>
    </div>
@endsection