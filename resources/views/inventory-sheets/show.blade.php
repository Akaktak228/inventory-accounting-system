@extends('layouts.app')

@section('title', 'Ведомость ' . $sheet->number)

@section('content')

    <div class="mb-7 flex flex-wrap items-center justify-between gap-4">

        <div>
            <h1 class="text-3xl font-bold">
                Ведомость {{ $sheet->number }}
            </h1>

            <p class="mt-2 text-slate-500">
                Подразделение: {{ $sheet->department->name }}
            </p>

            <p class="text-slate-500">
                Помещение: {{ $sheet->room?->name ?? 'Все помещения подразделения' }}
            </p>

            <p class="text-slate-500">
                Создал: {{ $sheet->creator->name }}
            </p>
        </div>

        <div>
            @if($sheet->status === 'in_progress')
                <span class="rounded-full bg-blue-100 px-4 py-2 text-blue-700">
                Проверка проводится
            </span>
            @else
                <span class="rounded-full bg-green-100 px-4 py-2 text-green-700">
                Инвентаризация завершена
            </span>
            @endif
        </div>

    </div>

    <div class="mb-6 grid gap-4 sm:grid-cols-3">

        <div class="rounded-xl bg-white p-5 shadow">
            <div class="text-sm text-slate-500">Всего строк</div>
            <div class="mt-2 text-2xl font-bold">{{ $sheet->lines->count() }}</div>
        </div>

        <div class="rounded-xl bg-white p-5 shadow">
            <div class="text-sm text-slate-500">Проверено</div>
            <div class="mt-2 text-2xl font-bold text-green-600">
                {{ $sheet->lines->where('inspection_status', 'inspected')->count() }}
            </div>
        </div>

        <div class="rounded-xl bg-white p-5 shadow">
            <div class="text-sm text-slate-500">Осталось проверить</div>
            <div class="mt-2 text-2xl font-bold text-orange-600">
                {{ $sheet->lines->where('inspection_status', 'pending')->count() }}
            </div>
        </div>

    </div>

    <div class="overflow-x-auto rounded-xl bg-white shadow">

        <table class="w-full text-left text-sm">

            <thead class="bg-slate-50">
            <tr>
                <th class="p-4">Инвентарный номер</th>
                <th class="p-4">Наименование</th>
                <th class="p-4">Учётное помещение</th>
                <th class="p-4">Результат</th>
                <th class="p-4">Фактическое помещение</th>
                <th class="p-4">Состояние</th>
                <th class="p-4">Проверка</th>
            </tr>
            </thead>

            <tbody>

            @foreach($sheet->lines as $line)
                <tr class="border-t align-top">

                    <td class="p-4 font-semibold">
                        {{ $line->inventory_number_snapshot }}
                    </td>

                    <td class="p-4">
                        {{ $line->item_name_snapshot }}
                    </td>

                    <td class="p-4">
                        {{ $line->accounting_room_snapshot ?: 'Не указано' }}
                    </td>

                    <td class="p-4">
                        @if($line->presence_status === 'present')
                            Найдено
                        @elseif($line->presence_status === 'missing')
                            Отсутствует
                        @elseif($line->presence_status === 'surplus')
                            Излишек
                        @else
                            —
                        @endif
                    </td>

                    <td class="p-4">
                        {{ $line->actualRoom?->name ?? '—' }}
                    </td>

                    <td class="p-4">
                        @if($line->condition === 'good')
                            Исправно
                        @elseif($line->condition === 'needs_repair')
                            Требуется ремонт
                        @elseif($line->condition === 'unusable')
                            Непригодно
                        @else
                            —
                        @endif
                    </td>

                    <td class="min-w-72 p-4">

                        @if($line->inspection_status === 'pending' && $sheet->status === 'in_progress')

                            <form
                                action="{{ route('inventory-lines.inspect', $line) }}"
                                method="POST"
                                class="space-y-3"
                            >
                                @csrf

                                <div>
                                    <label class="mb-1 block text-xs font-medium">
                                        Результат проверки
                                    </label>

                                    <select
                                        name="presence_status"
                                        required
                                        class="w-full rounded-lg border px-3 py-2"
                                    >
                                        <option value="present">Найдено</option>
                                        <option value="missing">Отсутствует</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="mb-1 block text-xs font-medium">
                                        Фактическое помещение
                                    </label>

                                    <select
                                        name="actual_room_id"
                                        class="w-full rounded-lg border px-3 py-2"
                                    >
                                        <option value="">Не выбрано</option>

                                        @foreach($rooms as $room)
                                            <option value="{{ $room->id }}">
                                                {{ $room->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="mb-1 block text-xs font-medium">
                                        Состояние
                                    </label>

                                    <select
                                        name="condition"
                                        class="w-full rounded-lg border px-3 py-2"
                                    >
                                        <option value="good">Исправно</option>
                                        <option value="needs_repair">Требуется ремонт</option>
                                        <option value="unusable">Непригодно</option>
                                    </select>
                                </div>

                                <button class="w-full rounded-lg bg-blue-600 px-3 py-2 text-white hover:bg-blue-700">
                                    Сохранить результат
                                </button>
                            </form>

                        @elseif($line->inspection_status === 'inspected')

                            <div class="font-semibold text-green-700">
                                Проверено
                            </div>

                            <div class="mt-1 text-xs text-slate-500">
                                {{ $line->inspected_by ? $line->inspector?->name : '' }}
                            </div>

                        @else

                            <span class="text-slate-500">
                                Ведомость закрыта
                            </span>

                        @endif

                    </td>

                </tr>
            @endforeach

            </tbody>

        </table>

    </div>

    @if($sheet->status === 'in_progress')

        <div class="mt-8 rounded-xl bg-white p-6 shadow">

            <h2 class="mb-4 text-xl font-bold">
                Добавление обнаруженного излишка
            </h2>

            <p class="mb-5 text-sm text-slate-500">
                Используйте эту форму, если обнаружен объект, которого нет в первоначальном учётном списке.
            </p>

            <form
                action="{{ route('inventory-sheets.surplus', $sheet) }}"
                method="POST"
                class="grid gap-4 md:grid-cols-2"
            >
                @csrf

                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Инвентарный номер или временный номер
                    </label>

                    <input
                        name="inventory_number"
                        required
                        class="w-full rounded-lg border px-4 py-3"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Наименование
                    </label>

                    <input
                        name="name"
                        required
                        class="w-full rounded-lg border px-4 py-3"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Фактическое помещение
                    </label>

                    <select
                        name="actual_room_id"
                        required
                        class="w-full rounded-lg border px-4 py-3"
                    >
                        <option value="">Выберите помещение</option>

                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}">
                                {{ $room->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Состояние
                    </label>

                    <select name="condition" required class="w-full rounded-lg border px-4 py-3">
                        <option value="good">Исправно</option>
                        <option value="needs_repair">Требуется ремонт</option>
                        <option value="unusable">Непригодно</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium">
                        Описание
                    </label>

                    <textarea
                        name="description"
                        rows="3"
                        class="w-full rounded-lg border px-4 py-3"
                    ></textarea>
                </div>

                <div class="md:col-span-2">
                    <button class="rounded-lg bg-emerald-600 px-5 py-3 text-white hover:bg-emerald-700">
                        Добавить излишек
                    </button>
                </div>

            </form>

        </div>

        @if(in_array(auth()->user()->role, ['admin', 'chairman'], true))

            <form
                action="{{ route('inventory-sheets.close', $sheet) }}"
                method="POST"
                class="mt-6"
                onsubmit="return confirm('Завершить инвентаризацию?')"
            >
                @csrf

                <button class="rounded-lg bg-green-600 px-6 py-3 font-semibold text-white hover:bg-green-700">
                    Завершить инвентаризацию
                </button>
            </form>

        @endif

    @endif

@endsection
