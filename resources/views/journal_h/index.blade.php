<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Journal</title>
</head>
<body>
<h1>Journal Entries (journal_h)</h1>

@if (session('success'))
    <div style="color:green">{{ session('success') }}</div>
@endif

<form method="GET" action="/journal-h" style="margin-bottom: 16px;">
    <input type="text" name="search_text" placeholder="Search" value="{{ request('search_text') }}">
    <select name="field">
        @php $field = request('field', 'jv_no'); @endphp
        @foreach(['jv_no','trans_date','remarks','last_update'] as $f)
            <option value="{{ $f }}" @selected($field === $f)>{{ $f }}</option>
        @endforeach
    </select>
    <button type="submit">Search</button>
    <a href="/journal-h" style="margin-left:8px;">Clear</a>
</form>

<a href="/journal-h/create">Create New</a>

<table border="1" cellpadding="6" cellspacing="0" style="margin-top:12px; width:100%;">
    <thead>
    <tr>
        <th></th>
        <th>JV No</th>
        <th>Date</th>
        <th>Remarks</th>
    </tr>
    </thead>
    <tbody>
    @forelse($journals as $j)
        <tr>
            <td>
                <a href="/journal-h/{{ $j->id }}/edit">Edit</a>
            </td>
            <td>{{ $j->jv_no }}</td>
            <td>{{ $j->trans_date }}</td>
            <td>{{ $j->remarks }}</td>
        </tr>
    @empty
        <tr><td colspan="4">No records</td></tr>
    @endforelse
    </tbody>
</table>
</body>
</html>

