@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-slate-100">New Supplies Category</h1>
    <form method="POST" action="{{ route('item-categories.store') }}" class="rounded-xl border border-slate-800 bg-slate-950/60 p-5">
        @csrf
        @include('item-categories._form')
    </form>
</div>
@endsection
