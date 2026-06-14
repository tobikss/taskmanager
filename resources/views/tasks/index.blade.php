@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">{{ __('messages.tasks') }}</h1>
    <a href="{{ route('tasks.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
        + {{ __('messages.create') }}
    </a>
</div>

@if($tasks->isEmpty())
    <p class="text-gray-500">{{ __('messages.no_tasks') }}</p>
@else
<div class="grid gap-4">
    @foreach($tasks as $task)
    <div class="bg-white rounded shadow p-4 flex justify-between items-center">
        <div>
            <a href="{{ route('tasks.show', $task) }}" class="font-semibold text-lg hover:text-indigo-600">{{ $task->title }}</a>
            <p class="text-sm text-gray-500">
                @if($task->category)
                    <span class="inline-block px-2 py-0 rounded text-white text-xs" style="background-color: {{ $task->category->color }}">
                        {{ $task->category->name }}
                    </span>
                @endif
                <span class="ml-2">{{ __('messages.'.$task->priority) }}</span>
                @if($task->due_date)
                    · {{ $task->due_date->format('d.m.Y') }}
                @endif
            </p>
        </div>
        <div class="flex items-center gap-3">
            <select class="status-select text-sm border rounded px-2 py-1" data-id="{{ $task->id }}">
                <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>{{ __('messages.pending') }}</option>
                <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>{{ __('messages.in_progress') }}</option>
                <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>{{ __('messages.completed') }}</option>
            </select>
            <a href="{{ route('tasks.edit', $task) }}" class="text-indigo-600 hover:underline text-sm">{{ __('messages.edit') }}</a>
            <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                @csrf @method('DELETE')
                <button type="submit" onclick="return confirm('{{ __('messages.confirm_delete') }}')" class="text-red-500 hover:underline text-sm">{{ __('messages.delete') }}</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endif

<script>
document.querySelectorAll('.status-select').forEach(select => {
    select.addEventListener('change', function() {
        fetch(`/tasks/${this.dataset.id}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ status: this.value })
        });
    });
});
</script>
@endsection