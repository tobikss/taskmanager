<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'TaskManager') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-white shadow mb-6">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center gap-6">
                <a href="{{ route('tasks.index') }}" class="font-bold text-xl text-violet-600">TaskManager</a>
                @auth
                <a href="{{ route('tasks.index') }}" class="text-gray-600 hover:text-violet-600">{{ __('messages.tasks') }}</a>
                <a href="{{ route('categories.index') }}" class="text-gray-600 hover:text-violet-600">{{ __('messages.categories') }}</a>
                @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.index') }}" class="text-gray-600 hover:text-violet-600">{{ __('messages.admin') }}</a>
                @endif
                @endauth
            </div>
            <div class="flex items-center gap-4">
                <form method="POST" action="{{ route('language.switch', 'lv') }}">
                    @csrf
                    <button type="submit" class="text-sm {{ app()->getLocale() == 'lv' ? 'font-bold text-violet-600' : 'text-gray-500' }}">LV</button>
                </form>
                <form method="POST" action="{{ route('language.switch', 'en') }}">
                    @csrf
                    <button type="submit" class="text-sm {{ app()->getLocale() == 'en' ? 'font-bold text-violet-600' : 'text-gray-500' }}">EN</button>
                </form>
                @auth
                <a href="{{ route('profile.edit') }}" class="text-gray-600 hover:text-violet-600">{{ __('messages.profile') }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-gray-600 hover:text-violet-600">{{ __('messages.logout') }}</button>
                </form>
                @endauth
            </div>
        </div>
    </nav>
    <main class="max-w-7xl mx-auto px-4">
        @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
        @endif
        @yield('content')
    </main>
</body>
</html>