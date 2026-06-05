@extends('layouts.default')

@section('content')
    <div>
        @include('gl_accounts.form', ['account' => $account])
    </div>
@endsection

