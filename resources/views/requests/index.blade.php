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

                        @if (auth()->user()->role === \App\UserRole::Master)
                            @if ($request->status === \App\RequestStatus::Assigned->value)
                                <button type="button"
                                    onclick="submitForm('{{ route('dashboard.requests.take', $request->id) }}', 'POST')"
                                    class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-md transition duration-200">
                                    Взять в работу
                                </button>
                            @elseif($request->status === \App\RequestStatus::InProgress->value)
                                <button type="button"
                                    onclick="submitForm('{{ route('dashboard.requests.complete', $request->id) }}', 'POST')"
                                    class="bg-purple-500 hover:bg-purple-600 text-white font-medium py-2 px-4 rounded-md transition duration-200">
                                    Завершить
                                </button>
                            @endif
                        @endif

                        <button type="button" onclick="openModal('modal-{{ $request->id }}')"
                            class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-md transition duration-200">
                            История
                        </button>
                    </div>
                </form>

                <x-modal id="modal-{{ $request->id }}" :title="'История изменений заявки № ' . $request->id">
                    @foreach ($request->auditLogs->sortByDesc('created_at') as $log)
                        @php
                            $oldValues = $log->old_values ?? [];
                            $newValues = $log->new_values ?? [];
                            $changedKeys = array_filter(
                                array_unique(array_merge(array_keys($oldValues), array_keys($newValues))),
                                fn($key) => $key !== 'updated_at',
                            );
                        @endphp

                        <div class="border-b pb-2">
                            <p class="text-sm text-gray-500">{{ $log->created_at->format('d.m.Y H:i') }} -
                                {{ $log->user->name ?? 'Система' }} - {{ $log->action }}</p>

                            @if ($log->action === 'created')
                                <p class="text-sm"><strong>Данные при создании:</strong></p>
                                <pre class="text-xs bg-gray-100 p-2 rounded">{{ json_encode($newValues, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) }}</pre>
                            @else
                                <p class="text-sm"><strong>Измененные поля:</strong></p>
                                <ul class="text-sm list-disc ml-5">
                                    @foreach ($changedKeys as $key)
                                        @php
                                            $oldValue = $oldValues[$key] ?? null;
                                            $newValue = $newValues[$key] ?? null;

                                            $format = function ($value) {
                                                if (is_array($value)) {
                                                    return json_encode(
                                                        $value,
                                                        JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT,
                                                    );
                                                }

                                                return (string) $value;
                                            };
                                        @endphp

                                        @if ($oldValue !== $newValue)
                                            @php
                                                if ($key === 'assignedTo') {
                                                    $oldValue = $oldValue
                                                        ? \App\Models\User::find($oldValue)->name
                                                        : null;

                                                    $newValue = $newValue
                                                        ? \App\Models\User::find($newValue)->name
                                                        : null;
                                                }
                                            @endphp

                                            <li>
                                                <span class="font-medium">{{ $key }}:</span>
                                                <span
                                                    class="text-gray-700">[{{ $oldValue === null ? '—' : $format($oldValue) }}]
                                                    → [{{ $newValue === null ? '—' : $format($newValue) }}]</span>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endforeach
                </x-modal>
            </li>
        @endforeach
    </ul>
    <div class="mt-5">
        {{ $requests->appends(request()->query())->links('vendor.pagination.tailwind') }}
    </div>
@endsection

@once
    @push('scripts')
        <script>
            function openModal(id) {
                document.getElementById(id).classList.remove('hidden');
            }

            function closeModal(id) {
                document.getElementById(id).classList.add('hidden');
            }

            function submitForm(action, method) {
                const form = event.target.closest('form');
                form.action = action;
                form.method = method;
                form.submit();
            }

            // Close modal when clicking outside
            window.addEventListener('click', function(event) {
                if (event.target.classList.contains('modal')) {
                    event.target.classList.add('hidden');
                }
            });
        </script>
    @endpush
@endonce
