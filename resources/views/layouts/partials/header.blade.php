<header class="bg-gray-800  text-white py-4 ">
    <div class="container w-auto mx-auto px-4 flex flex-col md:flex-row items-center justify-between">

        @auth

            <nav class="flex gap-4">
                <ul class="flex gap-4">
                    <li><a href="{{ route('dashboard') }}"
                            class="text-lg font-semibold hover:text-gray-300 transition duration-200">Главная</a></li>
                    @if (Auth::user()->isDispatcher())
                        <li><a href="{{ route('dashboard.requests.index') }}"
                                class="text-lg font-semibold hover:text-gray-300 transition duration-200">Все заявки</a></li>
                        <li><a href="{{ route('dashboard.requests.create') }}"
                                class="text-lg font-semibold hover:text-gray-300 transition duration-200">Создать заявку</a>
                        </li>
                    @endif
                    @if (Auth::user()->isMaster())
                        <li><a href="{{ route('dashboard.requests.my') }}"
                                class="text-lg font-semibold hover:text-gray-300 transition duration-200">Мои заявки</a>
                        </li>
                    @endif
                </ul>
            </nav>

            <div class="flex flex-col md:flex-row gap-2 items-center">
                <span class="text-lg font-semibold">{{ Auth::user()->name }}, роль: {{ Auth::user()->role }}.</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit"
                        class="text-lg font-semibold underline hover:text-gray-300 transition duration-200">
                        Выйти
                    </button>
                </form>
            </div>
        </div>
    @else
        <div class="container w-auto mx-auto px-4">
            <a href="{{ route('login') }}"
                class="text-lg font-semibold hover:text-gray-300 transition duration-200">Войти</a>
        </div>
    @endauth
</header>
