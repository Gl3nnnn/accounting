<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Journal</title>
</head>
<body>
<h1>Edit Journal Entry</h1>

<form method="POST" action="/journal-h/{{ $journal->id }}">
    @csrf
    @method('PUT')

    <div>
        <label>JV No</label><br>
        <input name="jv_no" value="{{ old('jv_no', $journal->jv_no) }}">
    </div>

    <div>
        <label>Trans Date</label><br>
        <input type="date" name="trans_date" value="{{ old('trans_date', $journal->trans_date) }}">
    </div>

    <div>
        <label>Remarks</label><br>
        <textarea name="remarks" rows="4">{{ old('remarks', $journal->remarks) }}</textarea>
    </div>

    <div>
        <label>Login ID</label><br>
        <input name="login_id" value="{{ old('login_id', $journal->login_id) }}">
    </div>

    <button type="submit">Update</button>
</form>

<form method="POST" action="/journal-h/{{ $journal->id }}" style="margin-top:16px;">
    @csrf
    @method('DELETE')
    <button type="submit" onclick="return confirm('Delete this journal?')">Delete</button>
</form>

<a href="/journal-h">Back</a>
</body>
</html>

