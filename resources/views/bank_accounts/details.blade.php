<!doctype html>
<html>
<head><meta charset="utf-8"><title>Bank Account Details</title></head>
<body>
<h1>Bank Account Details</h1>

<p><a href="/bank-accounts">Back</a></p>

<ul>
  <li><b>Account No:</b> {{ $account->bank_acct_no }}</li>
  <li><b>Account Name:</b> {{ $account->bank_acct_name }}</li>
  <li><b>Bank:</b> {{ $account->name_bank }}</li>
  <li><b>Bank Address/Branch:</b> {{ $account->bank_address }}</li>
  <li><b>GL Account ID:</b> {{ $account->gl_account_id }}</li>
</ul>

</body>
</html>

