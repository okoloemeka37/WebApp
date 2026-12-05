<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · Leadway Health</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <main class="grid min-h-screen lg:grid-cols-2">
        <section class="relative hidden flex-col justify-between overflow-hidden bg-slate-900 p-10 text-white lg:flex xl:p-14">
            <div class="absolute -right-28 -top-28 size-96 rounded-full bg-orange-500/20 blur-3xl"></div>
            <div class="absolute -bottom-36 -left-24 size-96 rounded-full bg-red-600/20 blur-3xl"></div>
            <div class="relative">
                <div class="flex items-center gap-3">
                    <div class="grid size-11 place-items-center rounded-2xl bg-orange-500 text-sm font-bold shadow-lg">LH</div>
                    <div>
                        <p class="font-bold tracking-tight">Leadway Health</p>
                        <p class="text-xs text-slate-400">Team administration</p>
                    </div>
                </div>
            </div>
            <div class="relative max-w-lg py-8">
                <p class="mb-3 text-xs font-bold uppercase tracking-[0.2em] text-orange-300">Support operations</p>
                <h1 class="text-4xl font-bold leading-tight tracking-tight xl:text-5xl">Everything your team needs, in one place.</h1>
                <p class="mt-5 max-w-md text-base leading-7 text-slate-300">Manage agent accounts and keep your customer support team connected.</p>
                <img src="{{ asset('leadway-admin.svg') }}" alt="Animated administrator working on a laptop in an orange chair" class="relative z-10 mx-auto mt-4 w-full max-w-[250px] rounded-3xl border-4 border-orange-400 bg-white p-1 shadow-2xl">
            </div>
            <div class="relative flex items-center gap-2 text-sm text-slate-400">
                <span class="size-2 rounded-full bg-emerald-400"></span>
                Secure administrator access
            </div>
        </section>

        <section class="flex items-center justify-center px-4 py-10 sm:px-8">
            <div class="w-full max-w-md">
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <div class="grid size-11 place-items-center rounded-2xl bg-orange-500 text-sm font-bold text-white shadow-sm">LH</div>
                    <div>
                        <p class="font-bold tracking-tight">Leadway Health</p>
                        <p class="text-xs text-slate-500">Team administration</p>
                    </div>
                </div>
                <img src="{{ asset('leadway-admin.svg') }}" alt="" class="mx-auto mb-5 w-48 rounded-2xl border-4 border-orange-400 bg-white p-1 shadow-xl lg:hidden">

                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-9">
                    <div class="mb-7">
                        <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-orange-700">Administrator portal</p>
                        <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">Welcome back</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-500">Sign in with your administrator account to continue.</p>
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
                            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus placeholder="you@company.com" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-orange-500 focus:ring-4 focus:ring-orange-100">
                        </div>
                        <div>
                            <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700">Password</label>
                            <input id="password" name="password" type="password" autocomplete="current-password" required placeholder="Enter your password" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-orange-500 focus:ring-4 focus:ring-orange-100">
                        </div>
                        <label class="flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
                            <input name="remember" type="checkbox" value="1" class="size-4 rounded border-slate-300 accent-red-600">
                            Remember me
                        </label>
                        <button type="submit" class="w-full rounded-xl bg-red-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                            Sign in to Leadway Health
                        </button>
                    </form>
                </div>
                <p class="mt-5 text-center text-xs text-slate-500">Authorized administrators only</p>
            </div>
        </section>
    </main>
</body>
</html>
