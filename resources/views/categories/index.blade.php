@extends('layouts.main')

@section('title', 'Manage Categories - EventHub')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Event Categories (Admin)</h1>
    <a href="{{ route('admin.categories.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">+ Add Category</a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-50 border-b text-xs uppercase text-gray-600">
            <tr>
                <th class="p-4">Name</th>
                <th class="p-4">Slug</th>
                <th class="p-4">Events Count</th>
                <th class="p-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y text-sm">
            @foreach($categories as $category)
                <tr>
                    <td class="p-4 font-semibold">{{ $category->name }}</td>
                    <td class="p-4 text-gray-500">{{ $category->slug }}</td>
                    <td class="p-4">{{ $category->events_count }}</td>
                    <td class="p-4 text-right space-x-2">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="text-amber-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline" onsubmit="return confirm('Delete this category?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $categories->links() }}</div>
@endsection