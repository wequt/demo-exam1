<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Админ панель') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="container mx-auto gap-2">
                    <div>
                        <h2>Фильтрация по турам</h2>
                        <ul>
                            <li><a href="{{ route('admin.index') }}">Все</a></li>
                            @foreach ($tours as $tour)
                                <li><a href="{{ route('admin.index', ['tour' => $tour -> id]) }}">{{ $tour -> title }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="grid grid-cols-6 border-b border-gray-500">
                        <div>ФИО</div>
                        <div>Количество мест</div>
                        <div>Дата тура</div>
                        <div>Название тура</div>
                        <div>Стоимость тура</div>
                        <div>Цена</div>
                    </div>
                    @foreach ($orders as $order)
                     <div class="grid grid-cols-6 border-b border-gray-500">
                        <div>
                            {{ $order -> user -> lastname }}
                            {{ $order -> user -> name }}
                            {{ $order -> user -> middlename }}
                        </div>
                        <div>{{ $order -> count }}</div>
                        <div>{{ $order -> tour -> date }}</div>
                        <div>{{ $order -> tour -> title }}</div>
                        <div>{{ $order -> tour -> cost }} &#8381</div>
                        <div>{{ $order -> tour -> cost * $order -> count }} &#8381</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>