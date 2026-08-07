@extends('layouts.default')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <h1 class="text-2xl font-bold text-slate-100">Edit Course Category</h1>
    <form method="POST" action="{{ route('course-categories.update', $category) }}" class="rounded-xl border border-slate-800 bg-slate-950/60 p-5">
        @csrf
        @method('PUT')
        @include('course-categories._form')
    </form>
</div>
@endsection
