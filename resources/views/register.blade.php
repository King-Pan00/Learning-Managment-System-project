@extends('layouts.app')

@section('title', 'form')

@section('content');

  <div class="ml-70  h-full">
          @if (session('success'))
              <div id="success-alert" class="mb-4 flex items-center justify-between rounded-lg border border-green-300 bg-green-50 p-4 text-sm text-green-800 shadow-xs transition-opacity duration-500" role="alert">
                  <div class="flex items-center gap-2.5">
                      <svg class="h-5 w-5 shrink-0 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                      </svg>
                      <span class="font-medium">{{ session('success') }}</span>
                  </div>

                  <button type="button" onclick="document.getElementById('success-alert').remove()" class="ml-4 rounded-md p-1 text-green-600 hover:bg-green-100 hover:text-green-900">
                      ✕
                  </button>
              </div>

              <script>
                  setTimeout(() => {
                      const alert = document.getElementById('success-alert');
                      if (alert) {
                          alert.classList.add('opacity-0'); // Smooth fade-out
                          setTimeout(() => alert.remove(), 500); // Remove from page after fade
                      }
                  }, 30000); // 30000 milliseconds = 30 seconds
              </script>
          @endif



            <!-- Connect this form to your PHP or Laravel registration route. -->
            <form action="{{ route('register.store')}}" method="post" class="space-y-5">
                @csrf
              <div>
                <label for="name" class="label mb-2">Full name</label>
                <br>
                <input
                  id="name"
                  name="name"
                  class="input w-100"
                  autocomplete="name"
                  placeholder="Enter your full name"
                  required
                />
              </div>

              <div>
                <label for="email" class="label mb-2">Email address</label>
                <br>
                <input
                  value="{{ old('email') }}"
                  id="email"
                  name="email"
                  type="email"
                  class="input w-100"
                  autocomplete="email"
                  placeholder="you@example.com"
                  required
                />
              </div>

              <div>
                <label for="password" class="label mb-2">Password</label>
                <br>
                <input
                  id="password"
                  name="password"
                  type="password"
                  class="input w-100"
                  autocomplete="new-password"
                  minlength="8"
                  placeholder="At least 8 characters"
                  aria-describedby="passwordHelp"
                  required
                />
                <p id="passwordHelp" class="mt-2 text-xs text-base-content/60">
                  Use at least 8 characters.
                </p>
              </div>

              <div>
                  <label for="role" class="block text-sm font-medium">Role</label>
                  
                  <select name="role" id="role" class="w-50  rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-sm text-gray-900">
                     <option value="admin">Admin</option>
                     <option value="instructor">Instructor</option>
                     <option value="student">Student</option>
                  </select>
              </div>




              <label class="label cursor-pointer items-start gap-3">
                <input name="terms" type="checkbox" class="checkbox checkbox-sm mt-0.5" required />
                <span class="leading-5">
                  I agree to the <a href="" class="link link-hover">terms and conditions</a>.
                </span>
              </label>
              <br>

              <button type="submit" class="btn btn-neutral w-40">Create account</button>
            </form>
     </div>  

@endsection