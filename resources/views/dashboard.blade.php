@extends('layouts.app')

@section('content')
    
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold mb-4">Добро пожаловать, {{ $user->name }}!</h2>
        <p class="text-gray-700 mb-4">Вы вошли в систему как <strong>{{ $user->role }}</strong>.</p>

        @if($user->isDispatcher())
            <p class="text-green-600">У вас есть доступ к панели управления диспетчера. Вы можете создавать и управлять заявками, назначать мастера, отменить заявку.</p>
        @else
            <p class="text-blue-600">У вас есть доступ к панели управления мастера. Вы можете просматривать заявки, взять в работу, завершить заявку.</p>
        @endif
    </div>
@endsection
