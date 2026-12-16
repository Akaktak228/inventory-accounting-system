@extends('layouts.app')

@section('title', 'Главная')

@section('content')

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

        <div class="relative mb-8 overflow-hidden rounded-3xl bg-slate-900 shadow-lg">

            <img
                src="{{ asset('images/banner.jpg') }}"
                alt="Инвентаризация имущества"
                class="h-64 w-full object-cover object-center opacity-75 sm:h-80 transition-transform duration-700 hover:scale-105"
            >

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
                <p class="mt-2 text-3xl font-bold text-blue-600">
                    {{ $activeSheetsCount }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
                <p class="text-sm font-medium text-slate-500">Завершённые инвентаризации</p>
                <p class="mt-2 text-3xl font-bold text-green-600">
                    {{ $closedSheetsCount }}
                </p>
            </div>
        </div>


        <div class="mt-8 rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
            <h2 class="mb-5 text-xl font-bold text-slate-900">
                Последние инвентаризационные ведомости
            </h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b bg-slate-50 text-slate-600">
                    <tr>
                        <th class="p-3 font-semibold">Номер</th>
                        <th class="p-3 font-semibold">Подразделение</th>
                        <th class="p-3 font-semibold">Помещение</th>
                        <th class="p-3 font-semibold">Статус</th>
                        <th class="p-3 font-semibold">Создатель</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                    @forelse($recentSheets as $sheet)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="p-3">
                                <a
                                    href="{{ route('inventory-sheets.show', $sheet) }}"
                                    class="font-semibold text-blue-600 hover:underline"
                                >
                                    {{ $sheet->number }}
                                </a>
                            </td>
                            <td class="p-3 text-slate-700">
                                {{ $sheet->department->name }}
                            </td>
                            <td class="p-3 text-slate-700">
                                {{ $sheet->room?->name ?? 'Все помещения подразделения' }}
                            </td>
                            <td class="p-3 text-slate-700">
                                {{ $sheet->status }}
                            </td>
                            <td class="p-3 text-slate-700">
                                {{ $sheet->creator->name }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-5 text-center text-slate-500">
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
