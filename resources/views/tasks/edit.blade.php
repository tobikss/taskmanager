@use('Illuminate\Support\Facades\Storage')

@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">{{ __('messages.edit') }} {{ __('messages.task') }}</h1>

    <div class="bg-white rounded shadow p-6">
       <form method="POST" action="{{ route('tasks.update', $task) }}" enctype="multipart/form-data">
            @csrf @method('PATCH')

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">{{ __('messages.title') }}</label>
                <input type="text" name="title" value="{{ old('title', $task->title) }}"
                    class="w-full border rounded px-3 py-2 @error('title') border-red-500 @enderror">
                @error('title')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">{{ __('messages.description') }}</label>
                <textarea name="description" rows="3" class="w-full border rounded px-3 py-2">{{ old('description', $task->description) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">{{ __('messages.status') }}</label>
                <select name="status" class="w-full border rounded px-3 py-2">
                    <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>{{ __('messages.pending') }}</option>
                    <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>{{ __('messages.in_progress') }}</option>
                    <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>{{ __('messages.completed') }}</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">{{ __('messages.priority') }}</label>
                <select name="priority" class="w-full border rounded px-3 py-2">
                    <option value="low" {{ $task->priority == 'low' ? 'selected' : '' }}>{{ __('messages.low') }}</option>
                    <option value="medium" {{ $task->priority == 'medium' ? 'selected' : '' }}>{{ __('messages.medium') }}</option>
                    <option value="high" {{ $task->priority == 'high' ? 'selected' : '' }}>{{ __('messages.high') }}</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">{{ __('messages.due_date') }}</label>
                <input type="date" name="due_date" value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}" class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium mb-1">{{ __('messages.category') }}</label>
                <select name="category_id" class="w-full border rounded px-3 py-2">
                    <option value="">-- {{ __('messages.category') }} --</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $task->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium mb-1">{{ __('messages.attachment') }}</label>
                    @if($task->attachment)
                <p class="text-sm text-gray-500 mb-1">{{ __('messages.current_file') }}: <a href="{{ Storage::url($task->attachment) }}" target="_blank" class="text-indigo-600 hover:underline">{{ __('messages.view_file') }}</a></p>
                    @endif
                <input type="file" name="attachment" class="w-full border rounded px-3 py-2">
            </div>
            <div class="flex gap-3">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
                    {{ __('messages.save') }}
                </button>
                <a href="{{ route('tasks.index') }}" class="text-gray-600 px-6 py-2 rounded border hover:bg-gray-50">
                    {{ __('messages.cancel') }}
                </a>
            </div>
        </form>
    </div>
</div>
@endsection