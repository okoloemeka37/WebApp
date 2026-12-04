<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · Agent Desk</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-neutral-100 text-neutral-900">
    <main class="mx-auto mt-16 max-w-sm rounded-lg bg-white p-6 shadow-sm">
        <h1 class="mb-5 text-xl font-bold">Admin sign in</h1>
        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="mb-1 block text-sm font-medium">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus class="w-full rounded-lg border border-neutral-300 px-3 py-2">
            </div>
            <div>
                <label for="password" class="mb-1 block text-sm font-medium">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required class="w-full rounded-lg border border-neutral-300 px-3 py-2">
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input name="remember" type="checkbox" value="1" class="size-4">
                Remember me
            </label>
            @error('email')
                <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
            @enderror
            <button type="submit" class="w-full rounded-lg bg-red-600 px-4 py-2 font-semibold text-white hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-red-600">
                Sign in
            </button>
        </form>
    </main>
</body>
</html>
