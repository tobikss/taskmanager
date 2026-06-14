@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">{{ __('messages.tasks') }}</h1>
    <a href="{{ route('tasks.create') }}" class="bg-violet-600 text-white px-4 py-2 rounded-lg hover:bg-violet-700 transition">
    + {{ __('messages.create') }}
    </a>
</div>

@if($tasks->isEmpty())
    <p class="text-gray-500">{{ __('messages.no_tasks') }}</p>
@else
<div class="grid gap-4">
    @foreach($tasks as $task)
    <div class="bg-white rounded-lg shadow p-4 flex justify-between items-center border-l-4 border-violet-500">
        <div>
            <a href="{{ route('tasks.show', $task) }}" class="font-semibold text-lg hover:text-violet-600">{{ $task->title }}</a>
            <p class="text-sm text-gray-500 mt-1">
                @if($task->category)
                    <span class="inline-block px-2 py-0.5 rounded text-white text-xs" style="background-color: {{ $task->category->color }}">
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
            <select class="status-select text-sm border border-gray-300 rounded-lg px-3 py-1.5 bg-white appearance-none pr-8 cursor-pointer" data-id="{{ $task->id }}" style="background-image: none;">
                <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>{{ __('messages.pending') }}</option>
                <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>{{ __('messages.in_progress') }}</option>
                <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>{{ __('messages.completed') }}</option>
            </select>
            <a href="{{ route('tasks.edit', $task) }}" class="text-violet-600 hover:underline text-sm">{{ __('messages.edit') }}</a>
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
document.querySelectorAll('.status-select').forEach(function(select) {
    select.addEventListener('change', function() {
        var id = this.dataset.id;
        var status = this.value;
        fetch('/taskmanager/public/tasks/' + id + '/status', {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ status: status })
        });
    });
});
</script>
@endsection