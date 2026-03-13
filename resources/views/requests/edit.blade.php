@extends('layouts.app')

@section('content')

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $route }}" class="space-y-4" id="requestForm">
        @csrf

        <div>
            <label for="clientName" class="block text-sm font-medium text-gray-700 mb-2">
                ФИО клиента:
            </label>
            <input type="text" name="clientName" id="clientName" value="{{ old('clientName') }}"
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @if ($errors->has('clientName')) is-invalid border-red-500 text-red-500 @endif"
                required>
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                Телефон:
            </label>
            <input name="phone" id="phone" placeholder="+7 (XXX) XXX-XX-XX" value="{{ old('phone') }}"
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @if ($errors->has('phone')) is-invalid border-red-500 text-red-500 @endif">
        </div>

        <div>
            <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                Адрес:
            </label>
            <textarea name="address" id="address"
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @if ($errors->has('address')) is-invalid border-red-500 text-red-500 @endif"
                required>
                {{ old('address') }}
                </textarea>
        </div>

        <div>
            <label for="problemText" class="block text-sm font-medium text-gray-700 mb-2">
                Проблема:
            </label>
            <textarea name="problemText" id="problemText"
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @if ($errors->has('problemText')) is-invalid border-red-500 text-red-500 @endif"
                required>
                {{ old('problemText') }}
                </textarea>
        </div>

        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                Статус:
            </label>
            <select name="user_id"
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @if ($errors->has('user_id')) is-invalid border-red-500 text-red-500 @endif">
                <option value="">-- Выберите статус --</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}">
                        {{ $status }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="master_id" class="block text-sm font-medium text-gray-700 mb-2">
                Назначить мастера:
            </label>
            <select name="master_id"
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @if ($errors->has('master_id')) is-invalid border-red-500 text-red-500 @endif">
                <option value="">-- Выберите мастера --</option>
                @foreach ($masters as $master)
                    <option value="{{ $master->id }}">
                        {{ $master->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit"
            class="w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-blue-500"
            {{ $errors->any() ? 'disabled' : '' }}>
            Сохранить
        </button>
    </form>


@endsection
