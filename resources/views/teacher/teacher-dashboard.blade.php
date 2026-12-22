
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="{{ asset('assets/images/favicon.svg') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/daisyui-5.css') }}">

    <script src="{{ asset('assets/js/tailwindcss-4.js') }}"></script>

    <title>Teacher Dashboard</title>
</head>

<body class="bg-base-200 font-sans text-base-content antialiased">

  <div>
    
<!-- Desktop Sidebar -->
<aside
    id="desktopSidebar"
    class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col border-r border-base-300 bg-base-100 lg:flex"
>
    <div class="flex h-16 items-center border-b border-base-300 px-6">
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-2.5 font-semibold tracking-tight">

            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-neutral text-sm font-bold text-neutral-content">
                LMS
            </span>

            <span>Learning Management System</span>
        </a>
    </div>

    <nav class="flex-1 overflow-y-auto p-2">
        <ul class="menu w-full gap-1">

            <li>
                <a href="{{ route('dashboard') }}" @class(['bg-black text-white' => request()->routeIs('dashboard*')])>
                    Teacher dashboard
                </a>
            </li>

           <li>
              <a href="{{ route('students') }}" @class(['bg-black text-white' => request()->routeIs('students*')])>
                Students list
               </a>
            </li>

            <li>
                <a href="{{ route('instructors') }}" @class(['bg-black text-white' => request()->routeIs('instructors*')])">Instructors</a>
            </li>

            <li>
                <a href="#">Courses</a>
            </li>

            <li>
                <a href="#">Lessons</a>
            </li>

            <li>
                <a href="#">Enrollments</a>
            </li>

            <li>
                <a href="{{ route('register.store')}}" @class(['bg-black text-white' => request()->routeIs('register')])>Register</a>
            </li>

        </ul>
    </nav>

    <div class="border-t border-base-300 p-4">
        <!-- Account dropdown: native details handles opening and closing. -->
        <details class="dropdown dropdown-top w-full" data-account-menu>
          <summary class="btn btn-ghost h-auto w-full justify-start gap-3 p-2 text-left">
            <span
              class="flex size-9 shrink-0 items-center justify-center rounded-full bg-base-200 text-xs font-semibold"
              aria-hidden="true"
            >
              AD
            </span>
            <span class="min-w-0 flex-1">
              <span class="block truncate text-sm font-medium">{{ Auth::user()->name}}</span>
              <span class="block truncate text-xs font-normal text-base-content/60">
                  {{ Auth::user()->email}}
              </span>
            </span>
            <svg
              class="size-4 shrink-0"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.8"
              stroke-linecap="round"
              stroke-linejoin="round"
              aria-hidden="true"
            >
              <path d="m8 9 4-4 4 4M8 15l4 4 4-4" />
            </svg>
          </summary>
          <ul
            class="dropdown-content menu z-10 mb-2 w-full rounded-box border border-base-300 bg-base-100 p-2 shadow-lg"
            aria-label="Account actions"
          >
            <!-- Edit profile opens the profile page; Log out opens the login page. -->
            <li>
              <a href="profile.html">
                <svg
                  class="size-4"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  aria-hidden="true"
                >
                  <path d="M4 20h4l10.5-10.5a2.8 2.8 0 0 0-4-4L4 16v4Z" />
                  <path d="m13.5 6.5 4 4" />
                </svg>
                Edit profile
              </a>
            </li>
          <li class="w-full">
               <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit">
                        Logout
                    </button>
                </form>
            </li>
          </ul>
        </details>
      </div>
</aside>

  </div>
    

    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
