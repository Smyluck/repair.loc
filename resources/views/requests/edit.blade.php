@extends('layouts.app')

@section('content')
    <form method="{{ $method }}" action="{{ $route }}" class="space-y-4" id="requestForm">
        @csrf

        @foreach(request()->query() as $key => $value)
            <input type="hidden" name="query_params[{{ $key }}]" value="{{ $value }}" />
        @endforeach
        
        <div>
            <label for="clientName" class="block text-sm font-medium text-gray-700 mb-2">
                ФИО клиента:
            </label>
            <input type="text" name="clientName" id="clientName"
                value="{{ old('clientName', $request->clientName ?? '') }}"
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('clientName') border-red-500 text-red-500 @enderror"
                required>
            @error('clientName')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                Телефон:
            </label>
            <input name="phone" id="phone" placeholder="+7 (XXX) XXX-XX-XX"
                value="{{ old('phone', $request->phone ?? '') }}"
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('phone') border-red-500 text-red-500 @enderror">
            @error('phone')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                Адрес:
            </label>
            <textarea name="address" id="address"
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('address') border-red-500 text-red-500 @enderror"
                required>{{ old('address', $request->address ?? '') }}</textarea>
            @error('address')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="problemText" class="block text-sm font-medium text-gray-700 mb-2">
                Проблема:
            </label>
            <textarea name="problemText" id="problemText"
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('problemText') border-red-500 text-red-500 @enderror"
                required>{{ old('problemText', $request->problemText ?? '') }}</textarea>
            @error('problemText')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-blue-500"
            {{ $errors->any() ? 'disabled' : '' }}>
            Сохранить
        </button>
    </form>


@endsection
