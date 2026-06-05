<!doctype html>
<html>
<head><meta charset="utf-8"><title>Bank Reconciliation</title></head>
<body>
<h1>Bank Reconciliation</h1>

@if (session('success'))
  <div style="color:green">{{ session('success') }}</div>
@endif

<a href="/bank-recon/create">Create New</a>

<table border="1" cellpadding="6" cellspacing="0" style="margin-top:12px; width:100%">
  <thead>
    <tr>
      <th>ID</th>
      <th>Statement Date</th>
      <th>Bank Account ID</th>
      <th>Beginning Balance</th>
      <th>Ending Balance</th>
      <th></th>
    </tr>
  </thead>
  <tbody>
  @forelse($recons as $r)
    <tr>
      <td>{{ $r->id }}</td>
      <td>{{ $r->date_stmnt }}</td>
      <td>{{ $r->bank_account_id }}</td>
      <td>{{ $r->balance_beg }}</td>
      <td>{{ $r->balance_end }}</td>
      <td>
        <a href="/bank-recon/{{ $r->id }}/edit">Edit</a>
        <form method="POST" action="/bank-recon/{{ $r->id }}" style="display:inline; margin-left:8px;">
          @csrf
          @method('DELETE')
          <button type="submit" onclick="return confirm('Delete this bank reconciliation?')">Delete</button>
        </form>
      </td>
    </tr>
  @empty
    <tr><td colspan="6">No records</td></tr>
  @endforelse
  </tbody>
</table>
</body>
</html>

