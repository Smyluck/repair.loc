@extends('layouts.app')

@section('content')
@auth
    <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Вы уже вошли в систему</h2>
        <p class="text-gray-700 mb-4">Вы вошли как {{ Auth::user()->name }} (роль: {{ Auth::user()->role }}).</p>
        <a href="{{ route('dashboard') }}"
            class="w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-200 text-center block">
            Перейти на главную
        </a>
    </div>
@else
    <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6">

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Quick login for existing users -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Быстрый вход (выберите пользователя):
                </label>
                <select name="user_id"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Выберите пользователя --</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">
                            {{ $user->name }} ({{ $user->role }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="text-center text-gray-500 text-sm">или</div>

            <!-- Manual login -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Email:
                </label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    Пароль:
                </label>
                <input type="password" name="password" id="password"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
            </div>

            <button type="submit"
                class="w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-200">
                Войти
            </button>
        </form>
    </div>
@endauth
@endsection
