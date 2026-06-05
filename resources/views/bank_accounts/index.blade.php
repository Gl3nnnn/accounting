<!doctype html>
<html>
<head><meta charset="utf-8"><title>Bank Accounts</title></head>
<body>
<h1>Bank Accounts</h1>

@if (session('success'))
    <div style="color:green">{{ session('success') }}</div>
@endif

<form method="GET" action="/bank-accounts" style="margin-bottom:12px;">
    <input type="text" name="search_text" placeholder="Search" value="{{ request('search_text') }}">
    <select name="field">
        @foreach(['bank_acct_no','bank_acct_name','name_bank','bank_address'] as $f)
            <option value="{{ $f }}" @selected(request('field', 'bank_acct_no') === $f)>{{ $f }}</option>
        @endforeach
    </select>
    <button type="submit">Search</button>
    <a href="/bank-accounts" style="margin-left:8px;">Clear</a>
</form>

<a href="/bank-accounts/create">Create New</a>

<table border="1" cellpadding="6" cellspacing="0" style="margin-top:12px; width:100%;">
    <thead>
    <tr>
        <th></th>
        <th>Acct No</th>
        <th>Acct Name</th>
        <th>Bank</th>
        <th>Address</th>
    </tr>
    </thead>
    <tbody>
    @forelse($accounts as $a)
        <tr>
            <td>
                <a href="/bank-accounts/{{ $a->id }}/edit">Edit</a>
                <form method="POST" action="/bank-accounts/{{ $a->id }}" style="display:inline; margin-left:8px;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Delete this bank account?')">Delete</button>
                </form>
            </td>
            <td>{{ $a->bank_acct_no }}</td>
            <td>{{ $a->bank_acct_name }}</td>
            <td>{{ $a->name_bank }}</td>
            <td>{{ $a->bank_address }}</td>
        </tr>
    @empty
        <tr><td colspan="5">No records</td></tr>
    @endforelse
    </tbody>
</table>
</body>
</html>

