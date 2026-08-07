@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header title="Edit Acknowledgement Receipt" description="Update supplier acknowledgement and VAT receipt." />

    @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
            <div class="font-semibold">Please fix the following:</div>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('acknowledgement-receipts.update', $receipt) }}" class="space-y-6">
        @csrf
        @method('PUT')
        <x-form-section title="Receipt details" description="Supplier acknowledgement receipt information.">
            @include('acknowledgement-receipts._form')
        </x-form-section>
    </form>
</div>

<script src="{{ asset('js/searchable-select.js') }}?v=20260805-2"></script>
@endsection
