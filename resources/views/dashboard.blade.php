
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
                  <p class="text-3xl font-semibold">1,248</p>
                  <span class="badge badge-soft badge-success badge-sm">+12%</span>
                </div>
              </div>
            </article>
            <article class="card card-border bg-base-100">
              <div class="card-body gap-0">
                <p class="text-sm text-base-content/60">Instructor </p>
                <div class="mt-2 flex items-end justify-between">
                  <p class="text-3xl font-semibold">342</p>
                  <span class="badge badge-soft badge-info badge-sm">+8%</span>
                </div>
              </div>
            </article>
            <article class="card card-border bg-base-100">
              <div class="card-body gap-0">
                <p class="text-sm text-base-content/60">Revenue</p>
                <div class="mt-2 flex items-end justify-between">
                  <p class="text-3xl font-semibold">$12.4k</p>
                  <span class="badge badge-soft badge-success badge-sm">+16%</span>
                </div>
              </div>
            </article>
            <article class="card card-border bg-base-100">
              <div class="card-body gap-0">
                <p class="text-sm text-base-content/60">Pending</p>
                <div class="mt-2 flex items-end justify-between">
                  <p class="text-3xl font-semibold">24</p>
                  <span class="badge badge-soft badge-warning badge-sm">Review</span>
                </div>
              </div>
            </article>
          </section>
          <section class="grid gap-6 xl:grid-cols-3">
            <div class="card card-border min-w-0 overflow-hidden bg-base-100 xl:col-span-2">
              <div class="flex items-center justify-between border-b border-base-300 px-5 py-4">
                <div>
                  <h2 class="font-semibold">Recent records</h2>
                  <p class="mt-1 text-xs text-base-content/60">Example reusable table block</p>
                </div>
                <a href="table.html" class="link link-hover text-sm">View all</a>
              </div>
              <div class="overflow-x-auto">
                <table class="table">
                  <thead class="bg-base-200">
                    <tr>
                      <th>Name</th>
                      <th>Status</th>
                      <th>Date</th>
                      <th class="text-right">Amount</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td class="font-medium">John Doe</td>
                      <td>
                        <span class="badge badge-soft badge-success badge-sm">Active</span>
                      </td>
                      <td class="text-base-content/60">Sep 20, 2026</td>
                      <td class="text-right">$120.00</td>
                    </tr>
                    <tr>
                      <td class="font-medium">Mia Chen</td>
                      <td>
                        <span class="badge badge-soft badge-warning badge-sm">Pending</span>
                      </td>
                      <td class="text-base-content/60">Sep 19, 2026</td>
                      <td class="text-right">$84.00</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="card card-border bg-base-100">
              <div class="card-body">
                <h2 class="card-title text-base">Quick actions</h2>
                <ul class="menu w-full gap-2 p-0">
                  <li>
                    <a href="form.html" class="block">
                      <p class="text-sm font-medium">Create new record</p>
                      <p class="mt-1 text-xs text-base-content/60">
                        Open the general form template.
                      </p>
                    </a>
                  </li>
                  <li>
                    <a href="table.html" class="block">
                      <p class="text-sm font-medium">Manage records</p>
                      <p class="mt-1 text-xs text-base-content/60">Open the table template.</p>
                    </a>
                  </li>
                  <li>
                    <a href="blank.html" class="block">
                      <p class="text-sm font-medium">Start a new page</p>
                      <p class="mt-1 text-xs text-base-content/60">Use the blank starter screen.</p>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </section>
        </div>
      </main>

    </div>

@endsection
