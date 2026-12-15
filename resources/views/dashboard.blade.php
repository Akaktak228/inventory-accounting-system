@extends('layouts.app')

@section('title', 'Главная')

@section('content')

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900">
            Главная панель
        </h1>

        <p class="mt-2 text-slate-500">
            Общая информация о состоянии инвентаризации организации.
        </p>
    </div>

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

        <div class="rounded-xl bg-white p-6 shadow">
            <p class="text-sm text-slate-500">Подразделения</p>
            <p class="mt-2 text-3xl font-bold">{{ $departmentsCount }}</p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow">
            <p class="text-sm text-slate-500">Помещения</p>
            <p class="mt-2 text-3xl font-bold">{{ $roomsCount }}</p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow">
            <p class="text-sm text-slate-500">Объекты имущества</p>
            <p class="mt-2 text-3xl font-bold">{{ $itemsCount }}</p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow">
            <p class="text-sm text-slate-500">Пользователи</p>
            <p class="mt-2 text-3xl font-bold">{{ $usersCount }}</p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow">
            <p class="text-sm text-slate-500">Активные инвентаризации</p>
            <p class="mt-2 text-3xl font-bold text-blue-600">
                {{ $activeSheetsCount }}
            </p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow">
            <p class="text-sm text-slate-500">Завершённые инвентаризации</p>
            <p class="mt-2 text-3xl font-bold text-green-600">
                {{ $closedSheetsCount }}
            </p>
        </div>

    </div>

    <div class="mt-8 rounded-xl bg-white p-6 shadow">

        <h2 class="mb-5 text-xl font-bold">
            Последние инвентаризационные ведомости
        </h2>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="border-b bg-slate-50 text-slate-600">
                <tr>
                    <th class="p-3">Номер</th>
                    <th class="p-3">Подразделение</th>
                    <th class="p-3">Помещение</th>
                    <th class="p-3">Статус</th>
                    <th class="p-3">Создатель</th>
                </tr>
                </thead>

                <tbody>
                @forelse($recentSheets as $sheet)
                    <tr class="border-b">
                        <td class="p-3">
                            <a
                                href="{{ route('inventory-sheets.show', $sheet) }}"
                                class="font-semibold text-blue-600 hover:underline"
                            >
                                {{ $sheet->number }}
                            </a>
                        </td>

                        <td class="p-3">
                            {{ $sheet->department->name }}
                        </td>

                        <td class="p-3">
                            {{ $sheet->room?->name ?? 'Все помещения подразделения' }}
                        </td>

                        <td class="p-3">
                            {{ $sheet->status }}
                        </td>

                        <td class="p-3">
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

@endsection
