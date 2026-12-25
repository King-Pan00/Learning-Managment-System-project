@extends('layouts.app');

@section('title','students');

@section('content')

     <div class="ml-70  h-full">
          <main class="max-w-7xl mx-auto p-6">
          <!-- Top Page Navbar / Header -->
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-slate-200">
               <div>
               <h1 class="text-2xl font-bold tracking-tight text-slate-900">Enrollments</h1>
               <p class="text-sm text-slate-500 mt-1">Manage student course enrollments and access.</p>
               </div>

               <!-- Primary Action Button -->
               <a href="#enroll-modal"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
               </svg>
               Enroll Student
               </a>
          </div>

          <!-- Filter Toolbar -->
          <div class="mt-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
               <!-- Search Input -->
               <div class="relative w-full md:w-80">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                    class="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
               </svg>
               <input type="text"
                         placeholder="Search student name or email..."
                         class="w-full rounded-lg border border-slate-300 bg-white pl-10 pr-4 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20" />
               </div>

               <!-- Course & Status Filters -->
               <div class="flex flex-wrap items-center gap-3">
               <select class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    <option value="">All Courses</option>
                    <option value="laravel">Laravel 12 Fundamentals</option>
                    <option value="tailwind">Tailwind CSS Mastery</option>
                    <option value="linux">Linux Basics</option>
               </select>

               <!-- Status Tabs -->
               <div class="inline-flex rounded-lg bg-slate-200/70 p-1 text-sm font-medium">
                    <button type="button" class="rounded-md bg-white px-3 py-1 text-slate-900 shadow-sm">All</button>
                    <button type="button" class="rounded-md px-3 py-1 text-slate-600 hover:text-slate-900">Active</button>
                    <button type="button" class="rounded-md px-3 py-1 text-slate-600 hover:text-slate-900">Withdrawn</button>
               </div>
               </div>
          </div>

          <!-- Enrollments Table -->
          <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
               <div class="overflow-x-auto">
               <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                    <th class="px-6 py-3.5">Student</th>
                    <th class="px-6 py-3.5">Course</th>
                    <th class="px-6 py-3.5">Enrolled Date</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                    <!-- Row 1: Active -->
                    <tr class="hover:bg-slate-50/80 transition">
                    <td class="px-6 py-4">
                         <div class="font-medium text-slate-900">Aung Kyaw</div>
                         <div class="text-xs text-slate-500">aungkyaw@example.com</div>
                    </td>
                    <td class="px-6 py-4 text-slate-700">Laravel 12 Fundamentals</td>
                    <td class="px-6 py-4 text-slate-500">Dec 20, 2026</td>
                    <td class="px-6 py-4">
                         <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                         Active
                         </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                         <button type="button" class="text-xs font-semibold text-rose-600 hover:text-rose-800">
                         Withdraw
                         </button>
                    </td>
                    </tr>

                    <!-- Row 2: Withdrawn -->
                    <tr class="hover:bg-slate-50/80 transition">
                    <td class="px-6 py-4">
                         <div class="font-medium text-slate-900">Su Myat</div>
                         <div class="text-xs text-slate-500">sumyat@example.com</div>
                    </td>
                    <td class="px-6 py-4 text-slate-700">Tailwind CSS Mastery</td>
                    <td class="px-6 py-4 text-slate-500">Dec 12, 2026</td>
                    <td class="px-6 py-4">
                         <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600 ring-1 ring-inset ring-slate-500/20">
                         Withdrawn
                         </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                         <button type="button" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                         Re-enroll
                         </button>
                    </td>
                    </tr>
                    </tbody>
               </table>
               </div>
          </div>
          </main>
     </div>  


@endsection