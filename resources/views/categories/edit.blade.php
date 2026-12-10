@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">{{ __('messages.edit') }} {{ __('messages.category') }}</h1>

    <div class="bg-white rounded shadow p-6">
        <form method="POST" action="{{ route('categories.update', $category) }}">
            @csrf @method('PATCH')

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">{{ __('messages.title') }}</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}"
                    class="w-full border rounded px-3 py-2 @error('name') border-red-500 @enderror">
                @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium mb-1">{{ __('messages.color') }}</label>
                <input type="color" name="color" value="{{ old('color', $category->color) }}" class="h-10 w-20 border rounded">
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
                    {{ __('messages.save') }}
                </button>
                <a href="{{ route('categories.index') }}" class="text-gray-600 px-6 py-2 rounded border hover:bg-gray-50">
                    {{ __('messages.cancel') }}
                </a>
            </div>
        </form>
    </div>
</div>
@endsection