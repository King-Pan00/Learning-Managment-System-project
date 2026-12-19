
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
                    Dashboard
                </a>
            </li>

           <li>
              <a href="{{ route('students') }}" @class(['bg-black text-white' => request()->routeIs('students*')])>
                Students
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
        <div class="text-sm font-medium">Admin User</div>
        <div class="text-xs text-base-content/60">admin@example.com</div>
    </div>
</aside>
