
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
                <a href="{{ route('dashboard')}}" @class(['bg-black text-white' => request()->routeIs('dashboard*')]) >
               <svg class="size-5 shrink-0" viewBox="0 0 24 24"fill="none"stroke="currentColor"stroke-width="1.8"stroke-linecap="round"stroke-linejoin="rounded aria-hidden="true"
              >
                <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
              </svg>
              <span>Dashboard</span>
            </a>
          </li>

           <li>
              <a href="{{ route('users') }}" @class(['bg-black text-white' => request()->routeIs('users*')])>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="8" r="4.5"/><path d="M12 3.5a4.5 4.5 0 0 1 0 9"/></svg>
                 <span>User</span>
               </a>
            </li>

            <li>
                <a href="{{ route('progress') }}" @class(['bg-black text-white' => request()->routeIs('progress*')])">
                  
                  <svg class="w-5 h-5 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 20h16" />
                    <path d="M7 16v-3" />
                    <path d="M12 16v-6" />
                    <path d="M17 16V7" />
                  </svg>


                  <span>Progress</span>
                </a>
            </li>

           <li>
                <details class="group">
                    <summary class="flex cursor-pointer list-none items-center justify-between rounded-lg  px-3 py-2 text-sm font-medium text-black">
                      <svg xmlns="http://w3.org" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-gray-400">
                        <path d="M2 7l10-4 10 4-10 4-10-4z" />
                        <path d="M6 10.5V16c0 1.7 2.7 3 6 3s6-1.3 6-3v-5.5" />
                        <path d="M22 7v6" />
                      </svg>
                        <span class="-ml-20">Courses</span>
                      
                    </summary>

                    <ul class="mt-1 space-y-1 pl-4">
                        <li>
                            <a href="{{ route('course')}}" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-white ">
                                All Courses
                            </a>
                        </li>
                        <li>
                            <a href="#" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-white">
                                Lessons
                            </a>
                        </li>
                    </ul>
                </details>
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
              <span class="block truncate text-sm font-medium">{{ Auth::user()->name }}</span>
              <span class="block truncate text-xs font-normal text-base-content/60">
               {{ Auth::user()->email }}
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
