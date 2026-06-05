@extends('layouts.default')

@section('content')
<div>
    <h1>Laravel shell is ready</h1>
    <p>Next: port legacy modules starting with <b>gl_account</b>.</p>
    <p><a href="{{ url('/gl-accounts') }}">Go to Chart of Accounts</a></p>
</div>
@endsection

