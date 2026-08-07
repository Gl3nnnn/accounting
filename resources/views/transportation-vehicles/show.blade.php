@extends('layouts.default')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Vehicle: {{ $vehicle->plate_no }}</h1>
        <div class="flex gap-2">
            <a href="{{ route('transportation-vehicles.edit', $vehicle->id) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Edit</a>
            <a href="{{ route('transportation-vehicles.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Back</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <dl class="grid grid-cols-2 gap-4">
            <dt class="text-gray-500">Plate No</dt>
            <dd class="text-gray-900">{{ $vehicle->plate_no }}</dd>

            <dt class="text-gray-500">Vehicle Name</dt>
            <dd class="text-gray-900">{{ $vehicle->vehicle_name ?? '-' }}</dd>

            <dt class="text-gray-500">Make</dt>
            <dd class="text-gray-900">{{ $vehicle->make ?? '-' }}</dd>

            <dt class="text-gray-500">Model</dt>
            <dd class="text-gray-900">{{ $vehicle->model ?? '-' }}</dd>

            <dt class="text-gray-500">Year</dt>
            <dd class="text-gray-900">{{ $vehicle->year ?? '-' }}</dd>

            <dt class="text-gray-500">Color</dt>
            <dd class="text-gray-900">{{ $vehicle->color ?? '-' }}</dd>

            <dt class="text-gray-500">Status</dt>
            <dd class="text-gray-900">
                <span class="px-2 py-1 text-xs rounded-full {{ $vehicle->status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $vehicle->status }}
                </span>
            </dd>

            <dt class="text-gray-500">Remarks</dt>
            <dd class="text-gray-900">{{ $vehicle->remarks ?? '-' }}</dd>

            <dt class="text-gray-500">Last Update</dt>
            <dd class="text-gray-900">{{ $vehicle->last_update ? \Carbon\Carbon::parse($vehicle->last_update)->setTimezone('Asia/Manila')->format('m/d/Y H:i') : '-' }}</dd>
        </dl>
    </div>
</div>
@endsection