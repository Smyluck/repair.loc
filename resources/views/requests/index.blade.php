@extends('layouts.app')

@section('content')
    <ul class="space-y-4">
        @foreach ($requests as $request)
            <li class="bg-white rounded-lg shadow-md p-4">
                <a href="{{ route('dashboard.requests.edit', $request->id) }}">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-lg font-semibold">{{ $request->title }}</h3>
                        <span class="text-sm text-gray-500">{{ $request->created_at->format('d.m.Y H:i') }}</span>
                    </div>
                    <p class="text-gray-700 mb-2">{{ $request->description }}</p>
                    <p class="text-sm text-gray-500 mb-2">Статус: {{ $request->status }}</p>
                    @if ($request->assignedMaster)
                        <p class="text-sm text-gray-500">Назначенный мастер: {{ $request->assignedMaster->name }}</p>
                    @else
                        <p class="text-sm text-gray-500">Мастер не назначен</p>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>

    
@endsection
