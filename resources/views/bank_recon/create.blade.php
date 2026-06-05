<!doctype html>
<html>
<head><meta charset="utf-8"><title>Create Bank Reconciliation</title></head>
<body>
<h1>Create Bank Reconciliation</h1>

<form method="POST" action="/bank-recon">
  @csrf
  <div>
    <label>Statement Date</label><br>
    <input type="text" name="date_stmnt" value="{{ old('date_stmnt') }}">
  </div>
  <div>
    <label>Bank Account ID</label><br>
    <input type="text" name="bank_account_id" value="{{ old('bank_account_id') }}">
  </div>
  <div>
    <label>Beginning Date</label><br>
    <input type="text" name="date_begin" value="{{ old('date_begin') }}">
  </div>
  <div>
    <label>Beginning Balance</label><br>
    <input type="text" name="balance_beg" value="{{ old('balance_beg') }}">
  </div>
  <div>
    <label>Ending Balance</label><br>
    <input type="text" name="balance_end" value="{{ old('balance_end') }}">
  </div>
  <div>
    <label>Service Charges</label><br>
    <input type="text" name="service_charge" value="{{ old('service_charge') }}">
  </div>
  <div>
    <label>Service GL Account ID</label><br>
    <input type="text" name="service_gl_account_id" value="{{ old('service_gl_account_id') }}">
  </div>
  <div>
    <label>Interest Earned</label><br>
    <input type="text" name="interest_earned" value="{{ old('interest_earned') }}">
  </div>
  <div>
    <label>Interest GL Account ID</label><br>
    <input type="text" name="interest_gl_account_id" value="{{ old('interest_gl_account_id') }}">
  </div>

  <button type="submit">Save</button>
</form>

<a href="/bank-recon">Back</a>
</body>
</html>

