@extends('layouts.app')

@section('title', 'Инвентаризация')

@section('content')

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold">Инвентаризационные ведомости</h1>

            <p class="mt-2 text-slate-500">
                Список созданных и проводимых инвентаризаций.
            </p>
        </div>

        @if(in_array(auth()->user()->role, ['admin', 'chairman'], true))
            <a
                href="{{ route('inventory-sheets.create') }}"
                class="rounded-lg bg-blue-600 px-5 py-3 text-white hover:bg-blue-700"
            >
                Создать ведомость
            </a>
        @endif
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50/80 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5 font-medium">Номер</th>
                    <th class="px-5 py-3.5 font-medium">Подразделение</th>
                    <th class="px-5 py-3.5 font-medium">Помещение</th>
                    <th class="px-5 py-3.5 text-right font-medium">Объектов</th>
                    <th class="px-5 py-3.5 font-medium">Статус</th>
                    <th class="px-5 py-3.5 font-medium">Дата создания</th>
                    <th class="px-5 py-3.5 text-right font-medium">Действие</th>
                </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">
                @forelse($sheets as $sheet)
                    <tr class="transition-colors hover:bg-slate-50">
                        <td class="px-5 py-3.5 font-mono text-xs font-semibold">
                            <a href="{{ route('inventory-sheets.show', $sheet) }}" class="text-blue-600 hover:underline">
                                #{{ $sheet->number }}
                            </a>
                        </td>

                        <td class="px-5 py-3.5 font-medium text-slate-900">
                            {{ $sheet->department->name }}
                        </td>

                        <td class="px-5 py-3.5 text-slate-600">
                            {{ $sheet->room?->name ?? 'Все помещения подразделения' }}
                        </td>

                        <td class="px-5 py-3.5 text-right font-medium tabular-nums text-slate-700">
                            {{ $sheet->lines_count }}
                        </td>

                        <td class="px-5 py-3.5 whitespace-nowrap">
                            @if($sheet->status === 'in_progress')
                                <span class="inline-flex items-center gap-1.5 rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-600/20">
                                    <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                                    В процессе
                                </span>
                            @elseif($sheet->status === 'closed')
                                <span class="inline-flex items-center gap-1.5 rounded-md bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                    Завершена
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-md bg-slate-100 px-2 py-1 text-xs font-medium text-slate-600 ring-1 ring-inset ring-slate-500/20">
                                    <span class="h-1.5 w-1.5 rounded-full bg-slate-500"></span>
                                    Черновик
                                </span>
                            @endif
                        </td>

                        <td class="px-5 py-3.5 tabular-nums text-slate-500">
                            {{ $sheet->created_at->format('d.m.Y') }}
                        </td>

                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <a
                                href="{{ route('inventory-sheets.show', $sheet) }}"
                                class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900"
                            >
                                Открыть
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-sm text-slate-500">
                            Инвентаризационных ведомостей пока нет.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($sheets->hasPages())
            <div class="border-t border-slate-200 bg-slate-50/50 px-5 py-3.5">
                {{ $sheets->links() }}
            </div>
        @endif
    </div>

@endsection
