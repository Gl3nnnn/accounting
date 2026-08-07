@extends('layouts.default')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Transportation Vehicles</h1>
        <a href="{{ route('transportation-vehicles.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">New Vehicle</a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <form method="GET" action="{{ route('transportation-vehicles.index') }}" class="p-4 bg-gray-50 border-b">
            <div class="flex gap-4">
                <input type="text" name="search_text" value="{{ request('search_text') }}" placeholder="Search..." class="border rounded px-3 py-2 flex-1">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Search</button>
            </div>
        </form>

        <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <x-sortable-th column="plate_no" label="Plate No" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase" />
                    <x-sortable-th column="vehicle_name" label="Vehicle Name" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase" />
                    <x-sortable-th column="model" label="Model" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase" />
                    <x-sortable-th column="make" label="Make" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase" />
                    <x-sortable-th column="status" label="Status" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase" />
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($vehicles as $vehicle)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('transportation-vehicles.show', $vehicle->id) }}" class="text-blue-600 hover:underline">{{ $vehicle->plate_no }}</a>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $vehicle->vehicle_name }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $vehicle->model }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $vehicle->make }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full {{ $vehicle->status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $vehicle->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <a href="{{ route('transportation-vehicles.edit', $vehicle->id) }}" class="text-green-600 hover:underline mr-3">Edit</a>
                        <form method="POST" action="{{ route('transportation-vehicles.destroy', $vehicle->id) }}" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No vehicles found.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>

        <div class="px-6 py-4 border-t"><x-table-summary :paginator="$vehicles" />{{ $vehicles->links() }}</div>
    </div>
</div>
@endsection
