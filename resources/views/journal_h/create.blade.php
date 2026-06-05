<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Create Journal</title>
</head>
<body>
<h1>Create Journal Entry</h1>

<form method="POST" action="/journal-h">
    @csrf
    <div>
        <label>JV No</label><br>
        <input name="jv_no" value="{{ old('jv_no') }}">
    </div>
    <div>
        <label>Trans Date</label><br>
        <input type="date" name="trans_date" value="{{ old('trans_date') }}">
    </div>
    <div>
        <label>Remarks</label><br>
        <textarea name="remarks" rows="4">{{ old('remarks') }}</textarea>
    </div>
    <div>
        <label>Login ID</label><br>
        <input name="login_id" value="{{ old('login_id') }}">
    </div>
    <button type="submit">Save</button>
</form>

<a href="/journal-h">Back</a>
</body>
</html>

