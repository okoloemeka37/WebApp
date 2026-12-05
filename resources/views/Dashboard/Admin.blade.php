<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Leadway Health · Agent Accounts</title>
@vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
<div class="min-h-screen">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-4 sm:px-6 lg:px-8">
            <div class="grid size-11 shrink-0 place-items-center rounded-2xl bg-orange-500 text-sm font-bold text-white shadow-sm">LH</div>
            <div>
                <h1 class="text-lg font-bold tracking-tight">Leadway Health</h1>
                <p class="text-sm text-slate-500">Account administration</p>
            </div>
            <div class="ml-auto hidden text-right sm:block">
                <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
                <p class="text-xs text-slate-500">Administrator</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                    Log out
                </button>
            </form>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="mb-1 text-xs font-bold uppercase tracking-[0.18em] text-orange-700">Overview</p>
                <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">Agent management</h2>
                <p class="mt-1 text-sm text-slate-500">Create accounts and manage access for your support team.</p>
            </div>
            <div class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-800">
                <span class="size-2 rounded-full bg-emerald-500"></span>
                System active
            </div>
        </div>

        <section class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Message statistics">
            <article class="rounded-2xl border-l-4 border-emerald-600 bg-orange-400 p-5 shadow-sm">
                <p class="text-sm font-medium text-orange-950">Synced groups</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-slate-950">{{ $stats['groups'] }}</p>
                <p class="mt-2 flex items-center gap-2 text-xs text-orange-950"><span class="size-2 rounded-full bg-emerald-700"></span>100% active on phone</p>
            </article>
            <article class="rounded-2xl border-l-4 border-emerald-600 bg-orange-400 p-5 shadow-sm">
                <p class="text-sm font-medium text-orange-950">Pending messages</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-slate-950">{{ $stats['pending'] }}</p>
                <p class="mt-2 text-xs text-orange-950">Requires agent response</p>
            </article>
            <article class="rounded-2xl border-l-4 border-emerald-600 bg-orange-400 p-5 shadow-sm">
                <p class="text-sm font-medium text-orange-950">Today's traffic</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-slate-950">{{ number_format($stats['traffic']) }}</p>
                <p class="mt-2 text-xs text-orange-950">Inbound and outbound messages</p>
            </article>
            <article class="rounded-2xl border-l-4 border-emerald-600 bg-orange-400 p-5 shadow-sm">
                <p class="text-sm font-medium text-orange-950">Avg. response time</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-slate-950">{{ $stats['avg'] }}</p>
                <p class="mt-2 text-xs text-orange-950">Across all agents today</p>
            </article>
        </section>

        <section class="grid grid-cols-1 items-start gap-5 xl:grid-cols-[0.8fr_1.5fr]">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-5">
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-orange-700">Team access</p>
                    <h2 id="formTitle" class="mt-1 text-lg font-bold tracking-tight">Create agent account</h2>
                    <p class="mt-1 text-sm text-slate-500">Add an agent to your support workspace.</p>
                </div>
                <form id="agentForm" method="POST" action="{{ route('agents.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_method" id="method" value="POST">
                    <input type="hidden" name="_edit_id" id="editId" value="{{ old('_edit_id') }}">

                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Agent name</label>
                        <input id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Ada Okafor" autocomplete="name" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-orange-500 focus:ring-4 focus:ring-orange-100">
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="ada@company.com" autocomplete="email" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-orange-500 focus:ring-4 focus:ring-orange-100">
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
                        <div class="flex gap-2">
                            <input id="password" name="password" type="password" placeholder="Set a password" autocomplete="new-password" class="min-w-0 flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-orange-500 focus:ring-4 focus:ring-orange-100">
                            <button class="shrink-0 rounded-xl border border-red-200 bg-red-50 px-3 text-sm font-semibold text-red-700 transition hover:bg-red-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600" id="gen" type="button">Generate</button>
                        </div>
                    </div>

                    <div class="err min-h-5 text-sm text-red-700" role="alert">{{ $errors->first() }}</div>

                    <div class="flex flex-wrap gap-2 border-t border-slate-100 pt-4">
                        <button class="rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600" id="save" type="submit">Create agent</button>
                        <button class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-500" id="cancel" type="button" hidden>Cancel</button>
                    </div>
                </form>
            </div>

            <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-orange-700">Directory</p>
                        <h2 class="mt-1 text-lg font-bold tracking-tight">Agent accounts</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ $total }} {{ $total === 1 ? 'account' : 'accounts' }} in your workspace</p>
                    </div>
                    <form method="GET" action="{{ route('agents.index') }}" class="w-full sm:w-64">
                        <label for="agentSearch" class="sr-only">Search agents</label>
                        <input id="agentSearch" name="q" value="{{ request('q') }}" placeholder="Search by name or email" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-100">
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm">
                        <thead>
                            <tr class="border-y border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                <th scope="col" class="px-3 py-3">Agent</th>
                                <th scope="col" class="px-3 py-3">Email</th>
                                <th scope="col" class="px-3 py-3">Created</th>
                                <th scope="col" class="px-3 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                        @forelse ($agents as $agent)
                            <tr class="transition hover:bg-slate-50">
                                <td class="whitespace-nowrap px-3 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="grid size-9 shrink-0 place-items-center rounded-xl bg-orange-100 text-xs font-bold text-orange-800">{{ strtoupper(substr($agent->name, 0, 2)) }}</div>
                                        <span class="font-semibold text-slate-800">{{ $agent->name }}</span>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-3 py-3.5 text-slate-600">{{ $agent->email }}</td>
                                <td class="whitespace-nowrap px-3 py-3.5 text-slate-500">{{ $agent->created_at?->format('d M Y') ?? 'N/A' }}</td>
                                <td class="whitespace-nowrap px-3 py-3.5">
                                    <div class="act flex items-center gap-2">
                                        <button type="button" class="js-edit rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
                                            data-id="{{ $agent->id }}"
                                            data-name="{{ $agent->name }}"
                                            data-email="{{ $agent->email }}">Edit</button>
                                        <button type="button" class="js-ask rounded-lg border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">Delete</button>
                                        <form class="confirm hidden items-center gap-2" method="POST" action="{{ route('agents.destroy', $agent) }}">
                                            @csrf
                                            @method('DELETE')
                                            <span class="text-xs font-medium text-slate-700">Delete {{ $agent->name }}?</span>
                                            <button class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-red-700">Yes</button>
                                            <button type="button" class="js-keep rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">Keep</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-12 text-center">
                                    <p class="font-semibold text-slate-700">No agent accounts yet</p>
                                    <p class="mt-1 text-sm text-slate-500">Create an account using the form to get started.</p>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>
</div>

@if (session('status'))
    <div class="fixed bottom-5 left-1/2 z-10 -translate-x-1/2 rounded-xl bg-slate-900 px-4 py-3 text-sm font-medium text-white shadow-lg transition-opacity duration-300" id="toast" role="status" aria-live="polite">{{ session('status') }}</div>
@endif

<script>
const base = "{{ url('agents') }}";
const $ = id => document.getElementById(id);
const form = $('agentForm');

function setEditMode(id) {
    form.action = base + '/' + id;
    $('method').value = 'PUT';
    $('editId').value = id;
    $('formTitle').textContent = 'Edit agent account';
    $('save').textContent = 'Save changes';
    $('cancel').hidden = false;
    $('password').placeholder = 'Leave blank to keep current password';
}

function setCreateMode() {
    form.action = "{{ route('agents.store') }}";
    $('method').value = 'POST';
    $('editId').value = '';
    ['name', 'email', 'password'].forEach(f => $(f).value = '');
    $('formTitle').textContent = 'Create agent account';
    $('save').textContent = 'Create agent';
    $('cancel').hidden = true;
    $('password').placeholder = 'Set a password';
    document.querySelector('.err').textContent = '';
}

document.querySelectorAll('.js-edit').forEach(btn => btn.addEventListener('click', () => {
    setEditMode(btn.dataset.id);
    $('name').value = btn.dataset.name;
    $('email').value = btn.dataset.email;
    $('password').value = '';
    document.querySelector('.err').textContent = '';
    $('name').focus();
}));

document.querySelectorAll('.js-ask').forEach(btn => btn.addEventListener('click', () => {
    const act = btn.closest('.act');
    act.querySelectorAll('.js-edit, .js-ask').forEach(b => b.style.display = 'none');
    act.querySelector('.confirm').style.display = 'flex';
}));

document.querySelectorAll('.js-keep').forEach(btn => btn.addEventListener('click', () => {
    const act = btn.closest('.act');
    act.querySelector('.confirm').style.display = 'none';
    act.querySelectorAll('.js-edit, .js-ask').forEach(b => b.style.display = '');
}));

$('cancel').addEventListener('click', setCreateMode);

$('gen').addEventListener('click', () => {
    const c = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $('password').value = Array.from(crypto.getRandomValues(new Uint8Array(10)), n => c[n % c.length]).join('');
});

// Keep edit mode if validation failed while editing.
if ($('editId').value) setEditMode($('editId').value);

// Hide the toast after a moment.
const toast = $('toast');
if (toast) setTimeout(() => toast.style.opacity = 0, 2200);
</script>
</body>
</html>