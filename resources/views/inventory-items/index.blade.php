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
            class="rounded-lg bg-blue-600 px-5 py-3 text-white hover:bg-blue-700"
        >
            Добавить имущество
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50/80 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5 font-medium">Инв. номер</th>
                    <th class="px-5 py-3.5 font-medium">Наименование</th>
                    <th class="px-5 py-3.5 font-medium">Подразделение</th>
                    <th class="px-5 py-3.5 font-medium">Помещение</th>
                    <th class="px-5 py-3.5 font-medium">Состояние</th>
                    <th class="px-5 py-3.5 text-right font-medium">Действия</th>
                </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">
                @forelse($items as $item)
                    <tr class="transition-colors hover:bg-slate-50">
                        <td class="px-5 py-3.5 font-mono text-xs font-semibold text-slate-700 whitespace-nowrap">
                            {{ $item->inventory_number }}
                        </td>

                        <td class="px-5 py-3.5 font-medium text-slate-900">
                            {{ $item->name }}
                        </td>

                        <td class="px-5 py-3.5 text-slate-600">
                            {{ $item->room->department->name }}
                        </td>

                        <td class="px-5 py-3.5 text-slate-600">
                            {{ $item->room->name }}
                        </td>

                        <td class="px-5 py-3.5 whitespace-nowrap">
                            @switch($item->condition)
                                @case('good')
                                    <span class="inline-flex items-center gap-1.5 rounded-md bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                        Исправно
                                    </span>
                                    @break

                                @case('needs_repair')
                                    <span class="inline-flex items-center gap-1.5 rounded-md bg-amber-50 px-2 py-1 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        Требуется ремонт
                                    </span>
                                    @break

                                @case('unusable')
                                    <span class="inline-flex items-center gap-1.5 rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                                        Непригодно
                                    </span>
                                    @break
                            @endswitch
                        </td>

                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-2">
                                <a
                                    href="{{ route('inventory-items.edit', $item) }}"
                                    class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900"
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

                                    <button
                                        type="submit"
                                        class="inline-flex items-center rounded-lg border border-transparent px-3 py-1.5 text-xs font-medium text-red-600 transition hover:border-red-200 hover:bg-red-50"
                                    >
                                        Удалить
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">
                            Имущество ещё не добавлено.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($items->hasPages())
            <div class="border-t border-slate-200 bg-slate-50/50 px-5 py-3.5">
                {{ $items->links() }}
            </div>
        @endif
    </div>

@endsection
