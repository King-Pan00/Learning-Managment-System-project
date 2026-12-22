
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="ml-60  h-full">
         <main class="mx-auto max-w-7xl p-4 sm:p-6 lg:p-8">
        <div class="space-y-8">
          <div>
            <p class="text-sm text-base-content/60">Overview</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight">Welcome back</h1>
          </div>
          <!-- Summary cards: Tailwind controls the grid; daisyUI styles each card -->
          <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="card card-border bg-base-100">
              <div class="card-body gap-0">
                <p class="text-sm text-base-content/60">Total Students</p>
                <div class="mt-2 flex items-end justify-between">
                  <p class="text-3xl font-semibold">{{ $totalStudent}}</p>
                  <span class="badge badge-soft badge-success badge-sm">+12%</span>
                </div>
              </div>
            </article>
            <article class="card card-border bg-base-100">
              <div class="card-body gap-0">
                <p class="text-sm text-base-content/60">Instructor </p>
                <div class="mt-2 flex items-end justify-between">
                  <p class="text-3xl font-semibold">{{ $totalInstructor}}</p>
                  <span class="badge badge-soft badge-info badge-sm">+8%</span>
                </div>
              </div>
            </article>
              <article class="card card-border bg-base-100">
              <div class="card-body gap-0">
                <p class="text-sm text-base-content/60">Admin </p>
                <div class="mt-2 flex items-end justify-between">
                  <p class="text-3xl font-semibold">{{ $totalAdmin}}</p>
                  <span class="badge badge-soft badge-info badge-sm">+8%</span>
                </div>
              </div>
            </article>
            <article class="card card-border bg-base-100">
              <div class="card-body gap-0">
                <p class="text-sm text-base-content/60">Courses</p>
                <div class="mt-2 flex items-end justify-between">
                  <p class="text-3xl font-semibold">200</p>
                  <span class="badge badge-soft badge-success badge-sm">+16%</span>
                </div>
              </div>
            </article>
            <article class="card card-border bg-base-100">
              <div class="card-body gap-0">
                <p class="text-sm text-base-content/60">Lessons</p>
                <div class="mt-2 flex items-end justify-between">
                  <p class="text-3xl font-semibold">24</p>
                  <span class="badge badge-soft badge-warning badge-sm">Review</span>
                </div>
              </div>
            </article>
          </section>
         
        </div>
      </main>

    </div>

@endsection
