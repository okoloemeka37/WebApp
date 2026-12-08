<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · Leadway Health</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-white text-slate-900 antialiased">
    <main class="min-h-screen lg:grid lg:grid-cols-[1.05fr_.95fr]">
        <section class="relative isolate flex min-h-[540px] flex-col justify-between overflow-hidden bg-gradient-to-br from-red-700 via-red-600 to-rose-500 px-6 py-7 text-white sm:px-10 sm:py-9 lg:min-h-screen lg:px-14 lg:py-10">
            <div class="absolute -right-24 -top-24 size-80 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute -bottom-28 -left-20 size-96 rounded-full bg-rose-950/20 blur-3xl"></div>
            <header class="relative flex items-center gap-3">
                <div class="grid size-11 place-items-center rounded-xl border border-white/25 bg-white/15 text-sm font-bold shadow-sm backdrop-blur">LH</div>
                <div>
                    <p class="font-bold tracking-tight">Leadway Health</p>
                    <p class="text-xs text-red-100">Administrator portal</p>
                </div>
            </header>

            <div class="relative mx-auto w-full max-w-2xl py-10 lg:py-8">
                <p class="mb-3 text-xs font-bold uppercase tracking-[0.2em] text-red-100">Support operations</p>
                <h1 class="max-w-xl text-3xl font-bold leading-tight tracking-tight sm:text-4xl xl:text-5xl">Great care starts with a connected team.</h1>
                <p class="mt-4 max-w-lg text-sm leading-6 text-red-50 sm:text-base">Bring your support team together and keep every customer conversation moving.</p>
                <img src="{{ asset('leadway-admin.svg') }}" alt="Animated Leadway Health support team working together" class="relative z-10 mx-auto mt-5 w-full max-w-[540px] drop-shadow-xl">
            </div>

            <div class="relative flex items-center gap-2 text-xs font-medium text-red-50">
                <span class="size-2 rounded-full bg-white"></span>
                Secure administrator access
            </div>
        </section>

        <section class="flex min-h-[560px] items-center justify-center px-6 py-12 sm:px-10 lg:min-h-screen lg:px-14">
            <div class="w-full max-w-md">
                <div class="mb-8">
                    <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-red-700">Administrator sign in</p>
                    <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">Welcome back</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-500">Sign in with your administrator account to continue.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus placeholder="you@company.com" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-red-500 focus:ring-4 focus:ring-red-100">
                    </div>
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700">Password</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required placeholder="Enter your password" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-red-500 focus:ring-4 focus:ring-red-100">
                    </div>
                    <label class="flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
                        <input name="remember" type="checkbox" value="1" class="size-4 rounded border-slate-300 accent-red-600">
                        Remember me
                    </label>
                    <button type="submit" class="w-full rounded-xl bg-red-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                        Sign in to Leadway Health
                    </button>
                </form>
                <p class="mt-7 border-t border-slate-100 pt-5 text-center text-xs text-slate-500">Authorized administrators only</p>
            </div>
        </section>
    </main>
</body>
</html>
