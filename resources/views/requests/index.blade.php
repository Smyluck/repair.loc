@extends('layouts.app')

@section('content')
    @include('requests.filter')

    <ul class="space-y-4">
        @foreach ($requests as $request)
            <li class="bg-white rounded-lg shadow-md p-4">
                <form method="POST" action="{{ route('dashboard.requests.update', $request->id) }}"
                    class="mb-4 flex flex-col md:flex-row items-start justify-between gap-4">

                    @csrf
                    @method('PUT')

                    @foreach (request()->query() as $key => $value)
                        <input type="hidden" name="query_params[{{ $key }}]" value="{{ $value }}" />
                    @endforeach

                    <div class="mb-2">
                        <p class="text-sm text-gray-500">
                            Дата создания:{{ $request->created_at->format('d.m.Y H:i') }},
                            Дата обновления:{{ $request->updated_at->format('d.m.Y H:i') }}
                        </p>

                        <h2 class="text-lg font-semibold">Заявка № {{ $request->id }}</h2>

                        <div>
                            <p class="text-gray-700"><b>Имя клиента:</b> {{ $request->clientName }}</p>
                            <p class="text-gray-700"><b>Телефон:</b> {{ $request->phone }}</p>
                            <p class="text-gray-700"><b>Адрес:</b> {{ $request->address }}</p>
                            <p class="text-gray-700"><b>Проблема:</b> {{ $request->problemText }}</p>
                            <p class="text-gray-700"><b>Мастер:</b> {{ $request->assignedMaster->name ?? 'Не назначен' }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-4 md:w-1/4 w-full">
                        <select name="status"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">-- Выберите статус --</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @if ((old('status') ?? isset($request->status) ? $request->status : '') == $status) selected @endif>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>

                        @if (isset($masters))
                            <select name="assignedTo"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @if ($request->status != 'assigned') hidden @endif">
                                <option value="">-- Выберите мастера --</option>
                                @foreach ($masters as $master)
                                    <option value="{{ $master->id }} " @if ((old('assignedTo') ?? isset($request->assignedTo) ? $request->assignedTo : '') == $master->id) selected @endif>
                                        {{ $master->name }}
                                    </option>
                                @endforeach
                            </select>
                        @endif

                        <button type="submit"
                            class=" bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-blue-500">
                            Сохранить
                        </button>
                    </div>
                </form>
            </li>
        @endforeach
    </ul>
    <div class="mt-5">
        {{ $requests->appends(request()->query())->links('vendor.pagination.tailwind') }}
    </div>
@endsection
