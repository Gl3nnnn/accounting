@extends('layouts.default')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-100">Edit Book</h1>
        <p class="text-sm text-slate-400">{{ $book->title }}</p>
    </div>
    <form method="POST" action="{{ route('books.update', $book) }}" class="rounded-xl border border-slate-800 bg-slate-950/60 p-5">
        @csrf
        @method('PUT')
        @include('books._form')
    </form>
</div>
@endsection
