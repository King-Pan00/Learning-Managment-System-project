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
            <span>SkillBridge LMS</span>
        </a>
    </div>

    <nav class="flex-1 overflow-y-auto p-2">
        <ul class="menu w-full gap-1">

            <li>
                <a href="{{ route('dashboard') }}" @class(['bg-black text-white' => request()->routeIs('dashboard')])>
                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21a8 8 0 0 0-16 0"/>
                        <circle cx="12" cy="8" r="4.5"/>
                    </svg>
                    <span>Users</span>
                </a>
            </li>

            <li>
                <a href="{{ route('progress') }}" @class(['bg-black text-white' => request()->routeIs('progress*')])>
                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 20h16" />
                        <path d="M7 16v-3" />
                        <path d="M12 16v-6" />
                        <path d="M17 16V7" />
                    </svg>
                    <span>Progress</span>
                </a>
            </li>

            <li>
                <details @if(request()->routeIs('course*')) open @endif>
                    <summary class="flex items-center gap-3 font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5 shrink-0">
                            <path d="M2 7l10-4 10 4-10 4-10-4z" />
                            <path d="M6 10.5V16c0 1.7 2.7 3 6 3s6-1.3 6-3v-5.5" />
                            <path d="M22 7v6" />
                        </svg>
                        <span>Courses</span>
                    </summary>

                    <ul class="mt-1 space-y-1">
                        <li>
                            <a href="{{ route('course') }}" @class(['bg-black text-white' => request()->routeIs('course')])>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-4 shrink-0">
                                    <path d="M2 7l10-4 10 4-10 4-10-4z" />
                                    <path d="M6 10.5V16c0 1.7 2.7 3 6 3s6-1.3 6-3v-5.5" />
                                    <path d="M22 7v6" />
                                </svg>
                                <span>All Courses</span>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-4 shrink-0">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                </svg>
                                <span>Lessons</span>
                            </a>
                        </li>

                        <li>
                                <a href="{{ route('create-course')}}">
                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 20H6.5A2.5 2.5 0 0 1 4 17.5v-11A2.5 2.5 0 0 1 6.5 4H18a1 1 0 0 1 1 1v6.5" />
                                        <path d="M4 16.5A2.5 2.5 0 0 1 6.5 14H12" />
                                        <path d="M18 14v6M15 17h6" />
                                   </svg>

                                <span>Create a course</span>
                            </a>
                        </li>
                    </ul>
                </details>
            </li>

            <li>
                <a href="{{ route('enrollment') }}" @class(['bg-black text-white' => request()->routeIs('enrollment*')])>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" class="size-5 shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3 1.5 1.5 3-3.75" />
                    </svg>
                    <span>Enrollments</span>
                </a>
            </li>

            <li>
                <a href="{{ route('register') }}" @class(['bg-black text-white' => request()->routeIs('register*')])>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" class="size-5 shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                    </svg>
                    <span>Create User</span>
                </a>
            </li>

        </ul>
    </nav>

    <div class="border-t border-base-300 p-4">
        <details class="dropdown dropdown-top w-full" data-account-menu>
            <summary class="btn btn-ghost h-auto w-full justify-start gap-3 p-2 text-left">
                <span
                    class="flex size-9 shrink-0 items-center justify-center rounded-full bg-base-200 text-xs font-semibold uppercase"
                    aria-hidden="true"
                >
                    {{ substr(Auth::user()->name, 0, 2) }}
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-sm font-medium">{{ Auth::user()->name }}</span>
                    <span class="block truncate text-xs font-normal text-base-content/60">
                        {{ Auth::user()->email }}
                    </span>
                </span>
                <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m8 9 4-4 4 4M8 15l4 4 4-4" />
                </svg>
            </summary>
            <ul
                class="dropdown-content menu z-10 mb-2 w-full rounded-box border border-base-300 bg-base-100 p-2 shadow-lg"
                aria-label="Account actions"
            >
                <li>
                    <a href="#">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 20h4l10.5-10.5a2.8 2.8 0 0 0-4-4L4 16v4Z" />
                            <path d="m13.5 6.5 4 4" />
                        </svg>
                        Edit profile
                    </a>
                </li>
                <li class="w-full">
                    <form action="{{ route('logout') }}" method="POST" class="w-full p-0">
                        @csrf
                        <button type="submit" class="w-full text-left text-error">
                            Logout
                        </button>
                    </form>
                </li>
            </ul>
        </details>
    </div>
</aside>