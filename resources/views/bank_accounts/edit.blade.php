<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Bank Account</title></head>
<body>
<h1>Edit Bank Account</h1>

<form method="POST" action="/bank-accounts/{{ $account->id }}">
    @csrf
    @method('PUT')

    <div>
        <label>Bank Account No</label><br>
        <input name="bank_acct_no" value="{{ old('bank_acct_no', $account->bank_acct_no) }}">
    </div>
    <div>
        <label>Bank Account Name</label><br>
        <input name="bank_acct_name" value="{{ old('bank_acct_name', $account->bank_acct_name) }}">
    </div>
    <div>
        <label>GL Account ID</label><br>
        <input name="gl_account_id" value="{{ old('gl_account_id', $account->gl_account_id) }}">
    </div>
    <div>
        <label>Bank Name</label><br>
        <input name="name_bank" value="{{ old('name_bank', $account->name_bank) }}">
    </div>
    <div>
        <label>Bank Address</label><br>
        <input name="bank_address" value="{{ old('bank_address', $account->bank_address) }}">
    </div>

    <button type="submit">Update</button>
</form>

<form method="POST" action="/bank-accounts/{{ $account->id }}" style="margin-top:16px;">
    @csrf
    @method('DELETE')
    <button type="submit" onclick="return confirm('Delete this bank account?')">Delete</button>
</form>

<a href="/bank-accounts">Back</a>
</body>
</html>

