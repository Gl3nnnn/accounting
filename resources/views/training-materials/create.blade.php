@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-slate-100">New Training Material</h1>
    <form method="POST" action="{{ route('training-materials.store') }}" enctype="multipart/form-data" class="rounded-xl border border-slate-800 bg-slate-950/60 p-5">
        @csrf
        @include('training-materials._form', ['courses' => $courses])
    </form>
</div>
@endsection
