@props([
    'id',
    'title' => null,
    'showCloseButton' => true,
])

<div id="{{ $id }}" class="modal fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            @if ($title)
                <h3 class="text-lg font-medium text-gray-900 mb-4">{{ $title }}</h3>
            @endif

            <div class="space-y-4 max-h-96 overflow-y-auto">
                {{ $slot }}
            </div>

            @if ($showCloseButton)
                <div class="flex justify-end mt-4">
                    <button type="button" onclick="closeModal('{{ $id }}')"
                        class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded-md transition duration-200">Закрыть</button>
                </div>
            @endif
        </div>
    </div>
</div>
