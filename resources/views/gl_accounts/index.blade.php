@extends('layouts.default')

@section('content')
    <div>
        <h1>Chart of Accounts (gl_account)</h1>

        @if (session('success'))
            <div style="color:green; margin: 10px 0">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div style="color:red; margin: 10px 0">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- Search (legacy: trans=search, supports field + search_text) --}}
        <form method="GET" action="{{ url('/gl-accounts') }}" style="margin: 10px 0">
            <label>Search Text:</label>
            <input type="text" name="search_text" value="{{ request('search_text') }}" />
            <label style="margin-left: 10px">Field:</label>
            <select name="field">
                @php
                    $allowedFields = [
                        'code_gl_account' => 'Account No.',
                        'title_gl_account' => 'Account Title',
                        'gl_account_type' => 'Account Category',
                        'currency' => 'Currency',
                        'notes' => 'Notes',
                        'parent_gl_account_id' => 'Parent Account Id',
                        'dep_gl_account_id' => 'Depreciation Account Id',
                        'contra_gl_account_id' => 'Contra Account Id',
                    ];
                    $currentField = request('field', 'code_gl_account');
                @endphp
                @foreach ($allowedFields as $value => $label)
                    <option value="{{ $value }}" {{ $currentField === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" style="margin-left: 10px">Search</button>
        </form>

        <table style="width:100%; border-collapse: collapse" border="1" cellpadding="4">
            <thead>
                <tr style="background:#eee">
                    <th></th>
                    <th>Account No.</th>
                    <th>Account Title</th>
                    <th>Account Category</th>
                    <th>Currency</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $rowno = 1;
                    $accounts = $accounts ?? collect();
                @endphp
                @forelse ($accounts as $acc)
                    <tr {{ ($rowno % 2 === 0) ? "style='background:#f7f7f7'" : '' }}>
                        <td align="center">
                            {{-- Legacy edit UI is modal-driven; for now only delete is wired to verify business rules. --}}
                            <form method="POST" action="{{ url('/gl-accounts/' . $acc->id) }}" onsubmit="return confirm('Delete this GL account?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="color:red">Delete</button>
                            </form>
                        </td>
                        <td>{{ $acc->code_gl_account }}</td>
                        <td>{{ $acc->title_gl_account }}</td>
                        <td>{{ $acc->gl_account_type }}</td>
                        <td>{{ $acc->currency }}</td>
                    </tr>
                    @php $rowno++; @endphp
                @empty
                    <tr>
                        <td colspan="5">No records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 12px; color:#666">
            Note: Create/Update forms are not yet ported (legacy module uses AJAX + build_post_values/build_update). Delete rules are enforced server-side to match legacy behavior.
        </div>
    </div>
@endsection

