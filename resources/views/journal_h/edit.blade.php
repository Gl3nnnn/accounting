@extends('layouts.default')

@section('content')
<div class="space-y-6">
    @unless(request()->boolean('modal'))
        <x-page-header title="Edit Journal Entry" description="Update the journal header and manage its lines." :breadcrumbs="[['label' => 'Journals', 'href' => '/journal-h'], ['label' => $journal->jv_no, 'href' => '/journal-h']]">
            <div class="flex flex-wrap items-center gap-2">
                <a href="/journal-h" class="inline-flex items-center gap-2 rounded-xl border border-sky-200 bg-white px-3.5 py-2 text-sm font-semibold text-sky-700 shadow-sm transition hover:border-sky-300 hover:bg-sky-50">← Back</a>
                @if(($journal->is_posted ?? 'N') === 'Y')
                    <form method="POST" action="/journal-h/{{ $journal->id }}/unpost" onsubmit="return confirm('Unpost this journal entry?')">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-amber-300 bg-amber-50 px-3.5 py-2 text-sm font-semibold text-amber-700 shadow-sm transition hover:bg-amber-100">Unpost</button>
                    </form>
                @else
                    <form method="POST" action="/journal-h/{{ $journal->id }}/post" onsubmit="return confirm('Post this journal entry to the General Ledger?')">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-3.5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-500">Post</button>
                    </form>
                @endif
            </div>
        </x-page-header>
    @endunless

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-bold text-rose-700">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3">
            <div class="text-sm font-extrabold text-rose-800">Please fix the following:</div>
            <div class="mt-2 space-y-1 text-sm font-semibold text-rose-700">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <form method="POST" action="/journal-h/{{ $journal->id }}" class="space-y-6">
        @csrf @method('PUT')
        <x-form-section title="Journal entry details" description="Journal voucher header information.">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">JV No</label>
                    <input type="text" name="jv_no" value="{{ old('jv_no', $journal->jv_no) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Trans Date</label>
                    <input type="date" name="trans_date" value="{{ old('trans_date', $journal->trans_date) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
            </div>
            <div class="mt-4">
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Remarks</label>
                <textarea name="remarks" rows="3" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">{{ old('remarks', $journal->remarks) }}</textarea>
            </div>
        </x-form-section>

        <div class="flex flex-wrap items-center gap-3">
            <a href="/journal-h" class="inline-flex items-center justify-center rounded-xl border border-sky-200 bg-white px-5 py-2.5 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50">Cancel</a>
            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800">Update Header</button>
        </div>
    </form>

    <x-panel-card class="overflow-hidden p-0" padding="p-0" title="Journal Lines" description="Add or remove debit/credit lines for this journal.">
        <form method="POST" action="/journal-d/upsert" id="add-line-form" class="border-b border-sky-100/80 bg-sky-50/40 p-5">
            @csrf
            <input type="hidden" name="journal_h_id" value="{{ $journal->id }}">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Debit Account</label>
                    <select name="deb_gl_account_id" data-searchable class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                        <option value="">-- Select --</option>
                        @foreach($glAccounts ?? [] as $gl)
                            <option value="{{ $gl->id }}">{{ $gl->code_gl_account }} - {{ $gl->title_gl_account }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Debit Amount</label>
                    <input type="number" name="deb_amount" step="0.01" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Credit Account</label>
                    <select name="cred_gl_account_id" data-searchable class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                        <option value="">-- Select --</option>
                        @foreach($glAccounts ?? [] as $gl)
                            <option value="{{ $gl->id }}">{{ $gl->code_gl_account }} - {{ $gl->title_gl_account }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Credit Amount</label>
                    <input type="number" name="cred_amount" step="0.01" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-emerald-600">Add Line</button>
                </div>
            </div>
        </form>

        <div id="journal-lines-wrap">
            @include('journal_h._lines', ['journal' => $journal])
        </div>
    </x-panel-card>
</div>

<script src="{{ asset('js/searchable-select.js') }}?v=20260805-2"></script>

<script>
(function () {
    'use strict';

    function lineToast(message, type) {
        var stack = document.querySelector('.bb-toast-stack');
        if (!stack) {
            stack = document.createElement('div');
            stack.className = 'bb-toast-stack';
            document.body.appendChild(stack);
        }
        var toast = document.createElement('div');
        toast.className = 'bb-toast bb-toast--' + (type || 'success');
        toast.innerHTML = '<strong></strong><span></span>';
        toast.querySelector('strong').textContent = type === 'error' ? 'Error' : 'Success';
        toast.querySelector('span').textContent = message;
        stack.appendChild(toast);
        requestAnimationFrame(function () { toast.classList.add('is-visible'); });
        window.setTimeout(function () {
            toast.classList.remove('is-visible');
            window.setTimeout(function () { toast.remove(); }, 180);
        }, 3600);
    }

    function applyLines(html) {
        var wrap = document.getElementById('journal-lines-wrap');
        if (wrap) wrap.innerHTML = html;
    }

    function addLineMessage(response) {
        if (response && response.message) {
            lineToast(response.message, response.errors ? 'error' : 'success');
        }
    }

    var addForm = document.getElementById('add-line-form');
    if (addForm) {
        addForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var form = e.target;
            var btn = form.querySelector('button[type=submit]');
            btn.disabled = true;
            btn.textContent = 'Adding...';
            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            }).then(function (res) {
                return res.json().then(function (data) {
                    if (!res.ok) {
                        var err = new Error(data.message || 'Could not add journal line.');
                        err.data = data;
                        throw err;
                    }
                    return data;
                });
            }).then(function (data) {
                applyLines(data.html);
                addLineMessage(data);
                form.querySelector('input[name="deb_amount"]').value = '';
                form.querySelector('input[name="cred_amount"]').value = '';
            }).catch(function (err) {
                if (err.data) {
                    addLineMessage(err.data);
                } else {
                    lineToast(err.message || 'Could not add journal line.', 'error');
                }
            }).finally(function () {
                btn.disabled = false;
                btn.textContent = 'Add Line';
            });
        });
    }

    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (!form.classList.contains('delete-line-form')) return;
        e.preventDefault();
        var message = form.getAttribute('data-confirm') || 'Delete this journal line?';
        if (!window.confirm(message)) return;
        var btn = form.querySelector('button[type=submit]');
        btn.disabled = true;
        btn.textContent = 'Deleting...';
        fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        }).then(function (res) { return res.json(); }).then(function (data) {
            applyLines(data.html);
            lineToast(data.message || 'Deleted.', 'success');
        }).catch(function () {
            lineToast('Delete failed. Please try again.', 'error');
        }).finally(function () {
            btn.disabled = false;
            btn.textContent = 'Delete';
        });
    });
})();
</script>
@endsection
