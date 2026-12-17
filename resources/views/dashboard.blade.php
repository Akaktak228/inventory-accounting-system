@extends('layouts.app')

@section('title', 'Главная')

@section('content')

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="relative mb-8 overflow-hidden rounded-3xl bg-slate-900 shadow-lg">
            <img src="{{ asset('images/banner.jpg') }}" alt="Инвентаризация имущества" class="h-64 w-full object-cover object-center opacity-75 sm:h-80 transition-transform duration-700 hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/40 to-transparent"></div>
            <div class="absolute bottom-0 left-0 p-6 sm:p-10">
                <h1 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
                    Главная панель
                </h1>
                <p class="mt-2 max-w-2xl text-sm text-slate-200 sm:text-base">
                    Общая информация о состоянии инвентаризации организации.
                </p>
            </div>
        </div>

        <div id="inventory-slider" class="relative mb-8 overflow-hidden rounded-3xl bg-slate-100 shadow-lg group">
            <div class="relative h-64 sm:h-80 lg:h-96">
                <div class="slider-slide absolute inset-0 opacity-100 transition-opacity duration-700">
                    <img src="{{ asset('images/slide-1.webp') }}" alt="Сотрудник проводит инвентаризацию" class="h-full w-full object-contain bg-white">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-900/90 to-transparent px-6 pb-8 pt-20 sm:px-10">
                        <h2 class="text-xl font-bold text-white sm:text-2xl">
                            Современная инвентаризация
                        </h2>
                        <p class="mt-2 text-sm text-slate-200 sm:text-base">
                            Удобный учёт имущества с использованием современных технологий.
                        </p>
                    </div>
                </div>

                <div class="slider-slide absolute inset-0 opacity-0 transition-opacity duration-700 pointer-events-none">
                    <img src="{{ asset('images/slide-2.webp') }}" alt="Контроль и проверка имущества" class="h-full w-full object-contain bg-white">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-900/90 to-transparent px-6 pb-8 pt-20 sm:px-10">
                        <h2 class="text-xl font-bold text-white sm:text-2xl">
                            Контроль имущества
                        </h2>
                        <p class="mt-2 text-sm text-slate-200 sm:text-base">
                            Проверка наличия объектов и контроль результатов инвентаризации.
                        </p>
                    </div>
                </div>

                <div class="slider-slide absolute inset-0 opacity-0 transition-opacity duration-700 pointer-events-none">
                    <img src="{{ asset('images/slide-3.webp') }}" alt="Сканирование штрихкодов имущества" class="h-full w-full object-contain bg-white">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-900/90 to-transparent px-6 pb-8 pt-20 sm:px-10">
                        <h2 class="text-xl font-bold text-white sm:text-2xl">
                            Быстрая идентификация объектов
                        </h2>
                        <p class="mt-2 text-sm text-slate-200 sm:text-base">
                            Упрощение процесса учёта и идентификации имущества организации.
                        </p>
                    </div>
                </div>

                <div class="slider-slide absolute inset-0 opacity-0 transition-opacity duration-700 pointer-events-none">
                    <img src="{{ asset('images/slide-4.webp') }}" alt="Управление складскими запасами" class="h-full w-full object-contain bg-white">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-900/90 to-transparent px-6 pb-8 pt-20 sm:px-10">
                        <h2 class="text-xl font-bold text-white sm:text-2xl">
                            Систематизированный учёт
                        </h2>
                        <p class="mt-2 text-sm text-slate-200 sm:text-base">
                            Удобное управление имуществом и контроль состояния организации.
                        </p>
                    </div>
                </div>
            </div>

            <button type="button" id="slider-prev" aria-label="Предыдущий слайд" class="absolute left-4 top-1/2 z-10 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/80 text-slate-800 shadow-md backdrop-blur transition hover:bg-white hover:scale-110">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-5 w-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/>
                </svg>
            </button>

            <button type="button" id="slider-next" aria-label="Следующий слайд" class="absolute right-4 top-1/2 z-10 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/80 text-slate-800 shadow-md backdrop-blur transition hover:bg-white hover:scale-110">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-5 w-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
                </svg>
            </button>

            <div class="absolute bottom-3 right-6 z-10 flex items-center gap-2 sm:right-10">
                <button type="button" aria-label="Слайд 1" class="slider-dot h-2.5 w-7 rounded-full bg-white transition-all duration-300"></button>
                <button type="button" aria-label="Слайд 2" class="slider-dot h-2.5 w-2.5 rounded-full bg-white/50 transition-all duration-300"></button>
                <button type="button" aria-label="Слайд 3" class="slider-dot h-2.5 w-2.5 rounded-full bg-white/50 transition-all duration-300"></button>
                <button type="button" aria-label="Слайд 4" class="slider-dot h-2.5 w-2.5 rounded-full bg-white/50 transition-all duration-300"></button>
            </div>
        </div> {{-- <-- Закрыли #inventory-slider --}}

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
                <p class="text-sm font-medium text-slate-500">Подразделения</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $departmentsCount }}</p>
            </div>
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
                <p class="text-sm font-medium text-slate-500">Помещения</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $roomsCount }}</p>
            </div>
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
                <p class="text-sm font-medium text-slate-500">Объекты имущества</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $itemsCount }}</p>
            </div>
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
                <p class="text-sm font-medium text-slate-500">Пользователи</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $usersCount }}</p>
            </div>
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
                <p class="text-sm font-medium text-slate-500">Активные инвентаризации</p>
                <p class="mt-2 text-3xl font-bold text-blue-600">{{ $activeSheetsCount }}</p>
            </div>
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
                <p class="text-sm font-medium text-slate-500">Завершённые инвентаризации</p>
                <p class="mt-2 text-3xl font-bold text-green-600">{{ $closedSheetsCount }}</p>
            </div>
        </div>

        <div class="mt-8 overflow-hidden rounded-xl border border-slate-200 bg-white">
            <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                <h2 class="text-base font-semibold text-slate-900">
                    Последние инвентаризационные ведомости
                </h2>
                <a href="{{ route('inventory-sheets.index') }}" class="text-sm font-medium text-blue-600 transition hover:text-blue-700">
                    Все ведомости
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50/80 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3 font-medium">Номер</th>
                        <th class="px-6 py-3 font-medium">Подразделение</th>
                        <th class="px-6 py-3 font-medium">Помещение</th>
                        <th class="px-6 py-3 font-medium">Статус</th>
                        <th class="px-6 py-3 font-medium">Создатель</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                    @forelse($recentSheets as $sheet)
                        <tr class="transition-colors hover:bg-slate-50">
                            <td class="px-6 py-3.5 font-mono text-xs font-semibold">
                                <a href="{{ route('inventory-sheets.show', $sheet) }}" class="text-blue-600 hover:underline">
                                    #{{ $sheet->number }}
                                </a>
                            </td>
                            <td class="px-6 py-3.5 font-medium text-slate-900">
                                {{ $sheet->department->name }}
                            </td>
                            <td class="px-6 py-3.5 text-slate-600">
                                {{ $sheet->room?->name ?? 'Все помещения подразделения' }}
                            </td>
                            <td class="px-6 py-3.5">
                                @php
                                    $isClosed = in_array(mb_strtolower($sheet->status), ['closed', 'completed', 'завершена', 'закрыта']);
                                @endphp
                                <span @class([
                                    'inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset',
                                    'bg-emerald-50 text-emerald-700 ring-emerald-600/20' => $isClosed,
                                    'bg-blue-50 text-blue-700 ring-blue-600/20' => !$isClosed,
                                ])>
                                    <span @class([
                                        'h-1.5 w-1.5 rounded-full',
                                        'bg-emerald-600' => $isClosed,
                                        'bg-blue-600' => !$isClosed,
                                    ])></span>
                                    {{ $sheet->status }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-slate-600">
                                {{ $sheet->creator->name }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-500">
                                Ведомостей пока нет.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
