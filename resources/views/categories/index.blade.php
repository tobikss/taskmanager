@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">{{ __('messages.categories') }}</h1>
    <a href="{{ route('categories.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
        + {{ __('messages.create') }}
    </a>
</div>

@if($categories->isEmpty())
    <p class="text-gray-500">{{ __('messages.no_categories') }}</p>
@else
<div class="grid gap-4">
    @foreach($categories as $category)
    <div class="bg-white rounded shadow p-4 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <div class="w-6 h-6 rounded-full" style="background-color: {{ $category->color }}"></div>
            <span class="font-medium">{{ $category->name }}</span>
            <span class="text-sm text-gray-500">({{ $category->tasks_count }} {{ __('messages.tasks') }})</span>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('categories.edit', $category) }}" class="text-indigo-600 hover:underline text-sm">{{ __('messages.edit') }}</a>
            <form method="POST" action="{{ route('categories.destroy', $category) }}">
                @csrf @method('DELETE')
                <button type="submit" onclick="return confirm('{{ __('messages.confirm_delete') }}')" class="text-red-500 hover:underline text-sm">{{ __('messages.delete') }}</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection