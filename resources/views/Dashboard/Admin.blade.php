<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Agent Desk · Agent Accounts</title>
@vite('resources/css/app.css')
</head>
<body>
<div class="mx-auto max-w-[1200px] p-4 text-[15px] leading-[1.45] text-neutral-900">
    <header class="mb-3.5 flex items-center gap-3">
        <div class="grid size-10 place-items-center rounded-full bg-neutral-900 font-bold text-white">AD</div>
        <div><h1 class="m-0 text-xl font-bold">Agent Desk</h1><div class="text-[13px] text-neutral-600">Create and manage agent logins</div></div>
        <form class="ml-auto" method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="whitespace-nowrap rounded-lg bg-red-600 px-3.5 py-2 font-semibold text-white hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-red-600">Log out</button>
        </form>
    </header>

    <section class="mb-3.5 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-lg border-l-4 border-green-600 bg-orange-400 p-4"><div class="text-[13px] text-orange-950">Synced Groups</div><div class="my-0.5 text-[28px] font-bold">{{ $stats['groups'] }}</div><div class="text-[13px] text-orange-950"><span class="mr-1 inline-block size-2 rounded-full bg-green-600"></span>100% active on phone</div></div>
        <div class="rounded-lg border-l-4 border-green-600 bg-orange-400 p-4"><div class="text-[13px] text-orange-950">Pending Messages</div><div class="my-0.5 text-[28px] font-bold">{{ $stats['pending'] }}</div><div class="text-[13px] text-orange-950">Requires agent response</div></div>
        <div class="rounded-lg border-l-4 border-green-600 bg-orange-400 p-4"><div class="text-[13px] text-orange-950">Today’s Traffic</div><div class="my-0.5 text-[28px] font-bold">{{ number_format($stats['traffic']) }}</div><div class="text-[13px] text-orange-950">Inbound &amp; outbound messages</div></div>
        <div class="rounded-lg border-l-4 border-green-600 bg-orange-400 p-4"><div class="text-[13px] text-orange-950">Avg. Response Time</div><div class="my-0.5 text-[28px] font-bold">{{ $stats['avg'] }}</div><div class="text-[13px] text-orange-950">Across all agents today</div></div>
    </section>

    <section class="grid grid-cols-1 items-start gap-3 min-[901px]:grid-cols-[340px_1fr]">
        {{-- Create / edit form --}}
        <div class="rounded-lg bg-white p-4">
            <h2 id="formTitle" class="mb-3 text-base font-semibold">Create agent account</h2>
            <form id="agentForm" method="POST" action="{{ route('agents.store') }}">
                @csrf
                <input type="hidden" name="_method" id="method" value="POST">
                <input type="hidden" name="_edit_id" id="editId" value="{{ old('_edit_id') }}">

                <label for="name" class="mb-1 mt-2.5 block text-[13px] text-neutral-600">Agent name</label>
                <input id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Ada Okafor" autocomplete="name" class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2">

                <label for="email" class="mb-1 mt-2.5 block text-[13px] text-neutral-600">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="ada@company.com" autocomplete="email" class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2">

                <label for="password" class="mb-1 mt-2.5 block text-[13px] text-neutral-600">Password</label>
                <div class="flex items-center gap-1.5">
                    <input id="password" name="password" type="password" placeholder="Set a password" autocomplete="new-password" class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2">
                    <button class="whitespace-nowrap rounded-lg bg-red-600 px-3.5 py-2 font-semibold text-white hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-red-600" id="gen" type="button">Generate</button>
                </div>

                <div class="err mt-2.5 min-h-[18px] text-[13px] text-red-700" role="alert">{{ $errors->first() }}</div>

                <div class="mt-4 flex gap-2">
                    <button class="whitespace-nowrap rounded-lg bg-red-600 px-3.5 py-2 font-semibold text-white hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-red-600" id="save" type="submit">Create agent</button>
                    <button class="whitespace-nowrap rounded-lg bg-red-600 px-3.5 py-2 font-semibold text-white hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-red-600" id="cancel" type="button" hidden>Cancel</button>
                </div>
            </form>
        </div>

        {{-- Agent accounts table --}}
        <div class="rounded-lg bg-white p-4">
            <div class="mb-2.5 flex flex-wrap items-center justify-between gap-2.5">
                <h2 class="m-0 text-base font-semibold">Agent accounts ({{ $total }})</h2>
                <form method="GET" action="{{ route('agents.index') }}">
                    <input name="q" value="{{ request('q') }}" placeholder="Search agents" aria-label="Search agents" class="w-[220px] rounded-lg border border-neutral-300 bg-white px-3 py-2">
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-sm">
                    <thead>
                        <tr><th class="border-b border-neutral-200 px-2.5 py-2 text-left text-[13px] font-semibold text-neutral-600">Agent name</th><th class="border-b border-neutral-200 px-2.5 py-2 text-left text-[13px] font-semibold text-neutral-600">Email</th><th class="border-b border-neutral-200 px-2.5 py-2 text-left text-[13px] font-semibold text-neutral-600">Created</th><th class="border-b border-neutral-200 px-2.5 py-2 text-left text-[13px] font-semibold text-neutral-600">Actions</th></tr>
                    </thead>
                    <tbody>
                    @forelse ($agents as $agent)
                        <tr>
                            <td class="whitespace-nowrap border-b border-neutral-200 p-2.5 align-middle"><div class="flex items-center gap-2.5"><div class="grid size-[34px] place-items-center rounded-full bg-neutral-900 text-xs font-bold text-white">{{ strtoupper(substr($agent->name, 0, 2)) }}</div><b>{{ $agent->name }}</b></div></td>
                            <td class="whitespace-nowrap border-b border-neutral-200 p-2.5 align-middle">{{ $agent->email }}</td>
                            <td class="whitespace-nowrap border-b border-neutral-200 p-2.5 align-middle">{{ $agent->created_at->format('d M Y') }}</td>
                            <td class="whitespace-nowrap border-b border-neutral-200 p-2.5 align-middle">
                                <div class="flex items-center gap-1.5">
                                    <button type="button" class="js-edit whitespace-nowrap rounded-lg bg-red-600 px-3 py-1.5 text-[13px] font-semibold text-white hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-red-600"
                                        data-id="{{ $agent->id }}"
                                        data-name="{{ $agent->name }}"
                                        data-email="{{ $agent->email }}">Edit</button>
                                    <button type="button" class="js-ask whitespace-nowrap rounded-lg bg-white px-3 py-1.5 text-[13px] font-semibold text-red-600 shadow-[inset_0_0_0_2px_#dc2626] hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-red-600">Delete</button>
                                    <form class="confirm hidden items-center gap-1.5" method="POST" action="{{ route('agents.destroy', $agent) }}">
                                        @csrf
                                        @method('DELETE')
                                        <span>Delete {{ $agent->name }}?</span>
                                        <button class="whitespace-nowrap rounded-lg bg-white px-3 py-1.5 text-[13px] font-semibold text-red-600 shadow-[inset_0_0_0_2px_#dc2626] hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-red-600">Yes, delete</button>
                                        <button type="button" class="js-keep whitespace-nowrap rounded-lg bg-red-600 px-3 py-1.5 text-[13px] font-semibold text-white hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-red-600">Keep</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-6 text-center text-neutral-600">No agent accounts found. Create one with the form.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

@if (session('status'))
    <div class="fixed bottom-5 left-1/2 -translate-x-1/2 rounded-lg bg-neutral-900 px-4 py-2 text-sm text-white transition-opacity duration-300" id="toast" role="status">{{ session('status') }}</div>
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