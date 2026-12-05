<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent sign in | Leadway Health</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <main class="grid min-h-screen lg:grid-cols-2">
        <section class="relative hidden flex-col justify-between overflow-hidden bg-slate-900 p-10 text-white lg:flex xl:p-14">
            <div class="absolute -right-28 -top-28 size-96 rounded-full bg-emerald-500/20 blur-3xl"></div>
            <div class="absolute -bottom-36 -left-24 size-96 rounded-full bg-orange-500/20 blur-3xl"></div>
            <div class="relative">
                <div class="flex items-center gap-3">
                    <div class="grid size-11 place-items-center rounded-2xl bg-orange-500 text-sm font-bold shadow-lg">LH</div>
                    <div>
                        <p class="font-bold tracking-tight">Leadway Health</p>
                        <p class="text-xs text-slate-400">Agent workspace</p>
                    </div>
                </div>
            </div>
            <div class="relative max-w-lg py-8">
                <p class="mb-3 text-xs font-bold uppercase tracking-[0.2em] text-emerald-300">Customer care</p>
                <h1 class="text-4xl font-bold leading-tight tracking-tight xl:text-5xl">Your conversations, all in one inbox.</h1>
                <p class="mt-5 max-w-md text-base leading-7 text-slate-300">Sign in to manage group messages and help customers with your team.</p>
                <img src="{{ asset('leadway-support.svg') }}" alt="Support agent managing a shared message inbox" class="relative z-10 mx-auto mt-6 w-full max-w-sm">
            </div>
            <div class="relative flex items-center gap-2 text-sm text-slate-400">
                <span class="size-2 rounded-full bg-emerald-400"></span>
                Agent workspace sign in
            </div>
        </section>

        <section class="flex items-center justify-center px-4 py-10 sm:px-8">
            <div class="w-full max-w-md">
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <div class="grid size-11 place-items-center rounded-2xl bg-orange-500 text-sm font-bold text-white shadow-sm">LH</div>
                    <div>
                        <p class="font-bold tracking-tight">Leadway Health</p>
                        <p class="text-xs text-slate-500">Agent workspace</p>
                    </div>
                </div>
                <img src="{{ asset('leadway-support.svg') }}" alt="" class="mx-auto mb-5 w-48 lg:hidden">

                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-9">
                    <div class="mb-7">
                        <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Agent portal</p>
                        <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">Welcome back</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-500">Sign in to open your support inbox.</p>
                    </div>

                    @if ($errors->has('failed'))
                        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                            {{ $errors->first('failed') }}
                        </div>
                    @endif

                    <form class="space-y-5" method="POST" action="{{ route('PostAgentLogin') }}">
                        @csrf
                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">Email address</label>
                            <input id="email" type="email" placeholder="agent@company.com" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100">
                            @error('email')
                                <p class="mt-1.5 text-sm text-red-700" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700">Password</label>
                            <input id="password" type="password" placeholder="Enter your password" name="password" autocomplete="current-password" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100">
                            @error('password')
                                <p class="mt-1.5 text-sm text-red-700" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                        <label for="remember_me" class="flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
                            <input id="remember_me" name="remember" type="checkbox" value="1" class="size-4 rounded border-slate-300 accent-emerald-600">
                            Keep me signed in
                        </label>
                        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                            Open agent inbox
                            <span aria-hidden="true">&rarr;</span>
                        </button>
                    </form>
                </div>
                <p class="mt-5 text-center text-xs text-slate-500">For authorized Leadway Health agents</p>
            </div>
        </section>
    </main>
</body>
</html>
