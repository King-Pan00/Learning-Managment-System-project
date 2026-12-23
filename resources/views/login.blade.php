<!DOCTYPE html>
<html lang="en" data-theme="light">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/svg+xml" href="assets/images/favicon.svg" />

    <!-- Local daisyUI components + Tailwind layout utilities (no build step) -->
    <link rel="stylesheet" href="assets/css/daisyui-5.css" />
    <script src="assets/js/tailwindcss-4.js"></script>
    <title>Log in - DashSeed</title>
  </head>
  <body class="bg-base-200 font-sans text-base-content antialiased">
    <main class="flex min-h-screen items-center justify-center p-4 sm:p-6">
      <div class="w-full max-w-md">
        <a
          href="index.html"
          class="mb-6 flex items-center justify-center gap-2.5 font-semibold tracking-tight"
          aria-label="DashSeed dashboard"
        >
          <span
            class="flex size-10 items-center justify-center rounded-xl bg-neutral text-base font-bold text-neutral-content"
          >
            LMS
          </span>
          <span class="text-xl">Learning Management System</span>
        </a>

        <section class="card card-border bg-base-100 shadow-sm" aria-labelledby="loginHeading">
          <div class="card-body gap-6">
            <div class="text-center">
              <h1 id="loginHeading" class="text-2xl font-semibold tracking-tight">Welcome back</h1>
              <p class="mt-2 text-sm text-base-content/60">Log in to your admin account.</p>
            </div>

            <!-- Connect this form to your PHP or Laravel login route. -->
            <form action="{{ route('login.signIn') }}" method="POST" class="space-y-5">
              @csrf
              <div>
                @error('email')
                     <div class="alert alert-error text-sm mb-4">
                       <span>{{ $message}}</span>
                     </div>
                @enderror
                <label for="email" class="label mb-2">Email address</label>
                <input
                  value="{{ old('email') }}"
                  id="email"
                  name="email"
                  type="email"
                  class="input w-full"
                  autocomplete="email"
                  placeholder="admin@example.com"
                  required
                />
              </div>

              <div>
                <div class="mb-2 flex items-center justify-between gap-4">
                  <label for="password" class="label p-0">Password</label>
                  <a href="#" class="link link-hover text-sm">Forgot password?</a>
                </div>
                <input
                  id="password"
                  name="password"
                  type="password"
                  class="input w-full"
                  autocomplete="current-password"
                  placeholder="Enter your password"
                  required
                />

              
              </div>

              <label class="label w-fit cursor-pointer gap-3">
                <input name="remember" type="checkbox" class="checkbox checkbox-sm" />
                <span>Remember me</span>
              </label>

              <button type="submit" class="btn btn-neutral w-full">Log in</button>
            </form>
          </div>
        </section>

        <p class="mt-6 text-center text-xs text-base-content/50">
          &copy; 2026 HiT Myanmar. Licensed under MIT.
        </p>
      </div>
    </main>
  </body>
</html>
