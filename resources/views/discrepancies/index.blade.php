@extends('layouts.app')

@section('title', 'Расхождения')

@section('content')

    <div class="mb-6">
        <h1 class="text-3xl font-bold">Обнаруженные расхождения</h1>

        <p class="mt-2 text-slate-500">
            Список отклонений, обнаруженных при проведении инвентаризации.
        </p>
    </div>

    <div class="overflow-x-auto rounded-xl bg-white shadow">

        <table class="w-full text-left text-sm">

            <thead class="bg-slate-50">
            <tr>
                <th class="p-4">Ведомость</th>
                <th class="p-4">Имущество</th>
                <th class="p-4">Тип расхождения</th>
                <th class="p-4">Описание</th>
                <th class="p-4">Статус</th>
                <th class="p-4">Действие</th>
            </tr>
            </thead>

            <tbody>

            @forelse($discrepancies as $discrepancy)
                <tr class="border-t">

                    <td class="p-4">
                        {{ $discrepancy->inventoryLine->inventorySheet->number }}
                    </td>

                    <td class="p-4">
                        {{ $discrepancy->inventoryLine->item_name_snapshot }}
                    </td>

                    <td class="p-4">
                        @switch($discrepancy->type)
                            @case('missing')
                                Отсутствие
                                @break

                            @case('surplus')
                                Излишек
                                @break

                            @case('wrong_room')
                                Несоответствие помещения
                                @break

                            @case('condition')
                                Состояние имущества
                                @break

                            @default
                                {{ $discrepancy->type }}
                        @endswitch
                    </td>

                    <td class="p-4">
                        {{ $discrepancy->description ?: '—' }}
                    </td>

                    <td class="p-4">
                        @if($discrepancy->reviewed_at)
                            <span class="rounded-full bg-green-100 px-3 py-1 text-green-700">
                                Рассмотрено
                            </span>
                        @else
                            <span class="rounded-full bg-orange-100 px-3 py-1 text-orange-700">
                                Не рассмотрено
                            </span>
                        @endif
                    </td>

                    <td class="p-4">

                        @if(!$discrepancy->reviewed_at)

                            <form
                                action="{{ route('discrepancies.resolve', $discrepancy) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PATCH')

                                <button class="rounded-lg bg-blue-600 px-3 py-2 text-white">
                                    Рассмотреть
                                </button>
                            </form>

                        @else

                            <span class="text-xs text-slate-500">
                                {{ $discrepancy->reviewer?->name }}
                            </span>

                        @endif

                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-6 text-center text-slate-500">
                        Расхождений пока нет.
                    </td>
                </tr>
            @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-5">{{ $discrepancies->links() }}</div>

@endsection
