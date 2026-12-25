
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
                <a href="{{ route('teacher-dashboard') }}" @class(['bg-black text-white' => request()->routeIs('teacher-dashboard*')])>
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <rect x="3.5" y="3.5" width="7" height="9" rx="1.5" />
                      <rect x="13.5" y="3.5" width="7" height="5" rx="1.5" />
                      <rect x="13.5" y="11.5" width="7" height="9" rx="1.5" />
                      <rect x="3.5" y="15.5" width="7" height="5" rx="1.5" />
                    </svg>

                     <span>Dashboard</span>
                </a>
            </li>

                        <li>
                <a href="{{ route('teacher-course') }}">
                  <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 6.5C10.4 5.2 8.2 4.5 6 4.5H3v14h3c2.2 0 4.4.7 6 2 1.6-1.3 3.8-2 6-2h3v-14h-3c-2.2 0-4.4.7-6 2Z" />
                    <path d="M12 6.5v14" />
                  </svg>

                  <span>
                     <span>Course</span>
                  </span>
                </a>
            </li>

            

            <li>
                <a href="{{ route('teacher-progress')}}" >
                  <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 19.5h18" />
                    <rect x="5" y="12" width="3" height="5" rx="1" />
                    <rect x="10.5" y="8.5" width="3" height="8.5" rx="1" />
                    <rect x="16" y="4.5" width="3" height="12.5" rx="1" />
                  </svg>
                   <span>Progress</span>
                </a>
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

                    <button type="submit" class="flex gap-1">
                         <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 20H5.5A1.5 1.5 0 0 1 4 18.5v-13A1.5 1.5 0 0 1 5.5 4H9" />
                            <path d="M16 16.5 20.5 12 16 7.5" />
                            <path d="M20.5 12H9.5" />
                          </svg>

                       <span>Logout</span>
                    </button>
                </form>
            </li>
          </ul>
        </details>
      </div>
</aside>

  </div>

    <div>
     <h1 class="ml-70">hello world</h1>
  </div>
    

    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
