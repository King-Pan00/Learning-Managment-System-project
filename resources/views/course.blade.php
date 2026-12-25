@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="ml-60 h-full">
        <main class="mx-auto max-w-7xl p-4 sm:p-6 lg:p-8">
            <div class="space-y-8">
                {{-- Header --}}
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="text-sm text-base-content/60">Overview</p>
                        <h1 class="mt-1 text-2xl font-semibold tracking-tight">Welcome back</h1>
                    </div>
                    <a href="{{ route('create-course')}}" class="btn btn-neutral btn-sm sm:btn-md">
                        + Create Course
                    </a>
                </div>

                {{-- Summary cards --}}
                <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <article class="card card-border bg-base-100">
                        <div class="card-body gap-0">
                            <p class="text-sm text-base-content/60">Total Courses</p>
                            <div class="mt-2 flex items-end justify-between">
                                <p class="text-3xl font-semibold">{{ $courseCount }}</p>
                                <span class="badge badge-soft badge-success badge-sm">+12%</span>
                            </div>
                        </div>
                    </article>

                    <article class="card card-border bg-base-100">
                        <div class="card-body gap-0">
                            <p class="text-sm text-base-content/60">Total Lessons</p>
                            <div class="mt-2 flex items-end justify-between">
                                <p class="text-3xl font-semibold">11</p>
                                <span class="badge badge-soft badge-info badge-sm">+8%</span>
                            </div>
                        </div>
                    </article>

                    <article class="card card-border bg-base-100">
                        <div class="card-body gap-0">
                            <p class="text-sm text-base-content/60">Published</p>
                            <div class="mt-2 flex items-end justify-between">
                                <p class="text-3xl font-semibold">
                                    {{ $courses->where('status', 'published')->count() }}
                                </p>
                                <span class="badge badge-soft badge-success badge-sm">Live</span>
                            </div>
                        </div>
                    </article>

                    <article class="card card-border bg-base-100">
                        <div class="card-body gap-0">
                            <p class="text-sm text-base-content/60">Drafts</p>
                            <div class="mt-2 flex items-end justify-between">
                                <p class="text-3xl font-semibold">
                                    {{ $courses->where('status', '!=', 'published')->count() }}
                                </p>
                                <span class="badge badge-soft badge-ghost badge-sm">Draft</span>
                            </div>
                        </div>
                    </article>
                </section>

                {{-- All Courses list --}}
                <section class="card card-border bg-base-100">
                    <div class="card-body p-0">
                        <div class="flex items-center justify-between border-b border-base-200 px-5 py-4">
                            <h2 class="text-base font-semibold">All Courses</h2>
                            <span class="text-sm text-base-content/60">{{ $courseCount }} total</span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>Status</th>
                                        <th class="text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($courses as $course)
                                        <tr class="hover:bg-base-200/40">
                                            <td class="font-medium">
                                                <a href="{{ route('course-show', $course) }}" class="hover:underline">
                                                    {{ $course->title }}
                                                </a>
                                            </td>
                                            <td>
                                                @if ($course->status === 'published')
                                                    <span class="badge badge-soft badge-success badge-sm">Published</span>
                                                @else
                                                    <span class="badge badge-soft badge-ghost badge-sm">
                                                        {{ ucfirst($course->status ?? 'draft') }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-right">
                                                <a href="{{ route('course-show', $course) }}" class="btn btn-ghost btn-xs">
                                                    View →
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="py-8 text-center text-base-content/60">
                                                No courses yet.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>
@endsection
