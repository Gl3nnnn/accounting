@extends('layouts.default')

@section('content')
<div class="flex min-h-[70vh] items-center justify-center px-4 py-12">
    <div class="max-w-xl rounded-[2rem] border border-sky-100 bg-white/90 p-8 text-center shadow-2xl shadow-sky-950/[0.08]">
        <div class="mx-auto mb-5 grid h-16 w-16 place-items-center rounded-2xl bg-sky-950 text-2xl font-black text-white shadow-lg shadow-sky-950/20">404</div>
        <h1 class="text-3xl font-black tracking-tight text-sky-950">Page Not Found</h1>
        <p class="mt-3 text-sm leading-6 text-slate-600">The page you are looking for does not exist or may have been moved. You can return to the dashboard and continue from there.</p>
        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <a href="{{ url('/') }}" class="inline-flex items-center justify-center rounded-2xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-lg shadow-sky-950/20 transition hover:bg-sky-800">Back to Dashboard</a>
            <a href="{{ url('/reports') }}" class="inline-flex items-center justify-center rounded-2xl border border-sky-200 bg-white px-5 py-2.5 text-sm font-extrabold text-sky-950 transition hover:bg-sky-50">Open Reports</a>
        </div>
    </div>
</div>
@endsection

