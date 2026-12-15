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
                class="rounded-lg bg-blue-600 px-5 py-3 text-white"
            >
                Создать ведомость
            </a>
        @endif
    </div>

    <div class="overflow-x-auto rounded-xl bg-white shadow">

        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50">
            <tr>
                <th class="p-4">Номер</th>
                <th class="p-4">Подразделение</th>
                <th class="p-4">Помещение</th>
                <th class="p-4">Объектов</th>
                <th class="p-4">Статус</th>
                <th class="p-4">Дата создания</th>
                <th class="p-4">Действие</th>
            </tr>
            </thead>

            <tbody>
            @forelse($sheets as $sheet)
                <tr class="border-t">
                    <td class="p-4 font-semibold">
                        {{ $sheet->number }}
                    </td>

                    <td class="p-4">
                        {{ $sheet->department->name }}
                    </td>

                    <td class="p-4">
                        {{ $sheet->room?->name ?? 'Все помещения подразделения' }}
                    </td>

                    <td class="p-4">{{ $sheet->lines_count }}</td>

                    <td class="p-4">
                        @if($sheet->status === 'in_progress')
                            <span class="rounded-full bg-blue-100 px-3 py-1 text-blue-700">
                                В процессе
                            </span>
                        @elseif($sheet->status === 'closed')
                            <span class="rounded-full bg-green-100 px-3 py-1 text-green-700">
                                Завершена
                            </span>
                        @else
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-slate-700">
                                Черновик
                            </span>
                        @endif
                    </td>

                    <td class="p-4">
                        {{ $sheet->created_at->format('d.m.Y') }}
                    </td>

                    <td class="p-4">
                        <a
                            href="{{ route('inventory-sheets.show', $sheet) }}"
                            class="text-blue-600 hover:underline"
                        >
                            Открыть
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-6 text-center text-slate-500">
                        Инвентаризационных ведомостей пока нет.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

    </div>

    <div class="mt-5">{{ $sheets->links() }}</div>

@endsection
