<!doctype html>
<html>
<head><meta charset="utf-8"><title>Create Bank Account</title></head>
<body>
<h1>Create Bank Account</h1>

<form method="POST" action="/bank-accounts">
    @csrf
    <div>
        <label>Bank Account No</label><br>
        <input name="bank_acct_no" value="{{ old('bank_acct_no') }}">
    </div>
    <div>
        <label>Bank Account Name</label><br>
        <input name="bank_acct_name" value="{{ old('bank_acct_name') }}">
    </div>
    <div>
        <label>GL Account ID</label><br>
        <input name="gl_account_id" value="{{ old('gl_account_id') }}">
    </div>
    <div>
        <label>Bank Name</label><br>
        <input name="name_bank" value="{{ old('name_bank') }}">
    </div>
    <div>
        <label>Bank Address</label><br>
        <input name="bank_address" value="{{ old('bank_address') }}">
    </div>
    <button type="submit">Save</button>
</form>

<a href="/bank-accounts">Back</a>
</body>
</html>

