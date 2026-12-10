@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">{{ __('messages.admin') }}</h1>

<h2 class="text-xl font-semibold mb-4">{{ __('messages.users') }}</h2>
<div class="bg-white rounded shadow mb-8">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left px-4 py-3 text-sm font-medium">{{ __('messages.name') }}</th>
                <th class="text-left px-4 py-3 text-sm font-medium">{{ __('messages.email') }}</th>
                <th class="text-left px-4 py-3 text-sm font-medium">{{ __('messages.tasks') }}</th>
                <th class="text-left px-4 py-3 text-sm font-medium">{{ __('messages.role') }}</th>
                <th class="text-left px-4 py-3 text-sm font-medium">{{ __('messages.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr class="border-t">
                <td class="px-4 py-3">{{ $user->name }}</td>
                <td class="px-4 py-3">{{ $user->email }}</td>
                <td class="px-4 py-3">{{ $user->tasks_count }}</td>
                <td class="px-4 py-3">{{ $user->role }}</td>
                <td class="px-4 py-3">
                    <form method="POST" action="{{ route('admin.updateUserRole', $user) }}" class="flex gap-2">
                        @csrf @method('PATCH')
                        <select name="role" class="text-sm border rounded px-2 py-1">
                            <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        <button type="submit" class="bg-indigo-600 text-white px-3 py-1 rounded text-sm hover:bg-indigo-700">
                            {{ __('messages.save') }}
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<h2 class="text-xl font-semibold mb-4">{{ __('messages.tasks') }}</h2>
<div class="bg-white rounded shadow">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left px-4 py-3 text-sm font-medium">{{ __('messages.title') }}</th>
                <th class="text-left px-4 py-3 text-sm font-medium">{{ __('messages.user') }}</th>
                <th class="text-left px-4 py-3 text-sm font-medium">{{ __('messages.status') }}</th>
                <th class="text-left px-4 py-3 text-sm font-medium">{{ __('messages.priority') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $task)
            <tr class="border-t">
                <td class="px-4 py-3">{{ $task->title }}</td>
                <td class="px-4 py-3">{{ $task->user->name }}</td>
                <td class="px-4 py-3">{{ __('messages.'.$task->status) }}</td>
                <td class="px-4 py-3">{{ __('messages.'.$task->priority) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection