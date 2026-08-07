@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Edit Location"
        description="Update warehouse or facility location details."
        :breadcrumbs="[['label' => 'Dashboard', 'href' => url('/')], ['label' => 'Fixed Asset Locations', 'href' => url('/fixed-asset-locations')], ['label' => 'Edit Location', 'href' => url('/fixed-asset-locations/' . $location->id . '/edit')]]"
    >
    </x-page-header>

    @if (session('error'))
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-bold text-rose-700">
            {{ session('error') }}
        </div>
    @endif

    <x-panel-card>
        <form method="POST" action="{{ url('/fixed-asset-locations/' . $location->id) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-1 block text-sm font-semibold text-sky-900">Location Name *</label>
                <input
                    type="text"
                    name="name_fixed_asset_location"
                    value="{{ old('name_fixed_asset_location', $location->name_fixed_asset_location) }}"
                    required
                    class="w-full rounded-xl border border-sky-200 px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                >
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold text-sky-900">Description</label>
                <textarea
                    name="desc_fixed_asset_location"
                    rows="3"
                    class="w-full rounded-xl border border-sky-200 px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                >{{ old('desc_fixed_asset_location', $location->desc_fixed_asset_location) }}</textarea>
            </div>

            <div class="flex items-center gap-4">
                <button
                    type="submit"
                    class="inline-flex h-[42px] items-center justify-center rounded-xl bg-sky-950 px-6 py-2 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800"
                >
                    Update Location
                </button>
                <a
                    href="{{ url('/fixed-asset-locations') }}"
                    class="inline-flex h-[42px] items-center justify-center rounded-xl border border-sky-200 bg-white px-5 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50"
                >
                    Cancel
                </a>
            </div>
        </form>
    </x-panel-card>
</div>
@endsection