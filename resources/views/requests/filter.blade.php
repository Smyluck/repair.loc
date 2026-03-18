  @if (isset($filterStatuses))
  <form method="GET" action="{{ route('dashboard.requests.index') }}"
      class="mb-4 flex flex-col md:flex-row items-end gap-4">
      @csrf
      <div>
          <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
              Статус:
          </label>
          <select name="status"
              class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option value="">-- Выберите статус --</option>
              @foreach ($filterStatuses as $status)
                  <option value="{{ $status }}" @if ($selectedStatus == $status) selected @endif>
                      {{ $status }}
                  </option>
              @endforeach
          </select>
      </div>

      <button type="submit"
          class=" bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-blue-500"
          {{ $errors->any() ? 'disabled' : '' }}>
          Применить фильтр
      </button>
  </form>
@endif