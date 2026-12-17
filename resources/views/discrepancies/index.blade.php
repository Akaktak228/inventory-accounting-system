@extends('layouts.app')

@section('title', 'Расхождения')

@section('content')

    <div class="mb-6">
        <h1 class="text-3xl font-bold">Обнаруженные расхождения</h1>

        <p class="mt-2 text-slate-500">
            Список отклонений, обнаруженных при проведении инвентаризации.
        </p>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50/80 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5 font-medium">Ведомость</th>
                    <th class="px-5 py-3.5 font-medium">Имущество</th>
                    <th class="px-5 py-3.5 font-medium">Тип расхождения</th>
                    <th class="px-5 py-3.5 font-medium">Описание</th>
                    <th class="px-5 py-3.5 font-medium">Статус</th>
                    <th class="px-5 py-3.5 text-right font-medium">Действие</th>
                </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">
                @forelse($discrepancies as $discrepancy)
                    <tr @class([
                        'transition-colors hover:bg-slate-50',
                        'bg-slate-50/40' => $discrepancy->reviewed_at,
                    ])>
                        <td class="px-5 py-3.5 font-mono text-xs font-semibold whitespace-nowrap">
                            <a
                                href="{{ route('inventory-sheets.show', $discrepancy->inventoryLine->inventorySheet) }}"
                                class="text-blue-600 hover:underline"
                            >
                                #{{ $discrepancy->inventoryLine->inventorySheet->number }}
                            </a>
                        </td>

                        <td class="px-5 py-3.5 font-medium text-slate-900">
                            {{ $discrepancy->inventoryLine->item_name_snapshot }}
                        </td>

                        <td class="px-5 py-3.5 whitespace-nowrap">
                            @switch($discrepancy->type)
                                @case('missing')
                                    <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">
                                        Отсутствие
                                    </span>
                                    @break

                                @case('surplus')
                                    <span class="inline-flex items-center rounded-md bg-indigo-50 px-2 py-1 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-600/20">
                                        Излишек
                                    </span>
                                    @break

                                @case('wrong_room')
                                    <span class="inline-flex items-center rounded-md bg-amber-50 px-2 py-1 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/20">
                                        Несоответствие помещения
                                    </span>
                                    @break

                                @case('condition')
                                    <span class="inline-flex items-center rounded-md bg-orange-50 px-2 py-1 text-xs font-medium text-orange-700 ring-1 ring-inset ring-orange-600/20">
                                        Состояние имущества
                                    </span>
                                    @break

                                @default
                                    <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-1 text-xs font-medium text-slate-700 ring-1 ring-inset ring-slate-500/20">
                                        {{ $discrepancy->type }}
                                    </span>
                            @endswitch
                        </td>

                        <td class="max-w-xs px-5 py-3.5 text-slate-600">
                            @if($discrepancy->description)
                                <span class="line-clamp-2">{{ $discrepancy->description }}</span>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>

                        <td class="px-5 py-3.5 whitespace-nowrap">
                            @if($discrepancy->reviewed_at)
                                <span class="inline-flex items-center gap-1.5 rounded-md bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                    Рассмотрено
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-md bg-amber-50 px-2 py-1 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/20">
                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                    Не рассмотрено
                                </span>
                            @endif
                        </td>

                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            @if(!$discrepancy->reviewed_at)
                                <form
                                    action="{{ route('discrepancies.resolve', $discrepancy) }}"
                                    method="POST"
                                    class="inline-block"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="inline-flex items-center rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-blue-700"
                                    >
                                        Рассмотреть
                                    </button>
                                </form>
                            @else
                                <div class="text-xs leading-tight">
                                    <div class="font-medium text-slate-700">
                                        {{ $discrepancy->reviewer?->name ?? '—' }}
                                    </div>
                                    <div class="tabular-nums text-slate-400">
                                        {{ $discrepancy->reviewed_at->format('d.m.Y H:i') }}
                                    </div>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">
                            Расхождений пока нет.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($discrepancies->hasPages())
            <div class="border-t border-slate-200 bg-slate-50/50 px-5 py-3.5">
                {{ $discrepancies->links() }}
            </div>
        @endif
    </div>

@endsection
