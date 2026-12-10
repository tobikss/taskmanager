@use('Illuminate\Support\Facades\Storage')

@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">{{ $task->title }}</h1>
        <a href="{{ route('tasks.index') }}" class="text-gray-600 hover:underline">← {{ __('messages.back') }}</a>
    </div>

    <div class="bg-white rounded shadow p-6">
        <div class="mb-4">
            <span class="text-sm font-medium text-gray-500">{{ __('messages.status') }}:</span>
            <span class="ml-2">{{ __('messages.'.$task->status) }}</span>
        </div>
        <div class="mb-4">
            <span class="text-sm font-medium text-gray-500">{{ __('messages.priority') }}:</span>
            <span class="ml-2">{{ __('messages.'.$task->priority) }}</span>
        </div>
        @if($task->due_date)
        <div class="mb-4">
            <span class="text-sm font-medium text-gray-500">{{ __('messages.due_date') }}:</span>
            <span class="ml-2">{{ $task->due_date->format('d.m.Y') }}</span>
        </div>
        @endif
        @if($task->category)
        <div class="mb-4">
            <span class="text-sm font-medium text-gray-500">{{ __('messages.category') }}:</span>
            <span class="ml-2 px-2 py-1 rounded text-white text-sm" style="background-color: {{ $task->category->color }}">
                {{ $task->category->name }}
            </span>
        </div>
        @endif
        @if($task->description)
        <div class="mb-4">
            <span class="text-sm font-medium text-gray-500">{{ __('messages.description') }}:</span>
            <p class="mt-1 text-gray-700">{{ $task->description }}</p>
        </div>
        @endif
        @if($task->attachment)
        <div class="mb-4">
            <span class="text-sm font-medium text-gray-500">{{ __('messages.attachment') }}:</span>
            <a href="{{ asset('storage/' . $task->attachment) }}" target="_blank" class="ml-2 text-violet-600 hover:underline">{{ __('messages.view_file') }}</a>
        </div>
        @endif
        <div class="flex gap-3 mt-6">
            <a href="{{ route('tasks.edit', $task) }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                {{ __('messages.edit') }}
            </a>
            <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                @csrf @method('DELETE')
                <button type="submit" onclick="return confirm('{{ __('messages.confirm_delete') }}')" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                    {{ __('messages.delete') }}
                </button>
            </form>
        </div>
    </div>
</div>
@endsection