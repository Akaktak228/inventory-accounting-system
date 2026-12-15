@extends('layouts.app')

@section('title', 'Имущество')

@section('content')

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold">Имущество</h1>
            <p class="mt-2 text-slate-500">
                Учёт объектов имущества организации.
            </p>
        </div>

        <a
            href="{{ route('inventory-items.create') }}"
            class="rounded-lg bg-blue-600 px-5 py-3 text-white"
        >
            Добавить имущество
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl bg-white shadow">

        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50">
            <tr>
                <th class="p-4">Инвентарный номер</th>
                <th class="p-4">Наименование</th>
                <th class="p-4">Подразделение</th>
                <th class="p-4">Помещение</th>
                <th class="p-4">Состояние</th>
                <th class="p-4">Действия</th>
            </tr>
            </thead>

            <tbody>
            @forelse($items as $item)
                <tr class="border-t">
                    <td class="p-4 font-semibold">
                        {{ $item->inventory_number }}
                    </td>

                    <td class="p-4">{{ $item->name }}</td>

                    <td class="p-4">{{ $item->room->department->name }}</td>

                    <td class="p-4">{{ $item->room->name }}</td>

                    <td class="p-4">
                        @switch($item->condition)
                            @case('good')
                                Исправно
                                @break

                            @case('needs_repair')
                                Требуется ремонт
                                @break

                            @case('unusable')
                                Непригодно
                                @break
                        @endswitch
                    </td>

                    <td class="p-4">
                        <div class="flex gap-3">
                            <a
                                href="{{ route('inventory-items.edit', $item) }}"
                                class="text-blue-600"
                            >
                                Изменить
                            </a>

                            <form
                                action="{{ route('inventory-items.destroy', $item) }}"
                                method="POST"
                                onsubmit="return confirm('Удалить объект имущества?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button class="text-red-600">
                                    Удалить
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-6 text-center">
                        Имущество ещё не добавлено.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

    </div>

    <div class="mt-5">{{ $items->links() }}</div>

@endsection
