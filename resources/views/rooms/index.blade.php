@extends('layouts.app')

@section('title', 'Помещения')

@section('content')

    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-3xl font-bold">Помещения</h1>

        <a
            href="{{ route('rooms.create') }}"
            class="rounded-lg bg-blue-600 px-5 py-3 text-white"
        >
            Добавить помещение
        </a>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50">
            <tr>
                <th class="p-4">Название</th>
                <th class="p-4">Подразделение</th>
                <th class="p-4">Расположение</th>
                <th class="p-4">Действия</th>
            </tr>
            </thead>

            <tbody>
            @forelse($rooms as $room)
                <tr class="border-t">
                    <td class="p-4">{{ $room->name }}</td>
                    <td class="p-4">{{ $room->department->name }}</td>
                    <td class="p-4">{{ $room->location ?: '—' }}</td>

                    <td class="p-4">
                        <div class="flex gap-3">
                            <a
                                href="{{ route('rooms.edit', $room) }}"
                                class="text-blue-600"
                            >
                                Изменить
                            </a>

                            <form
                                method="POST"
                                action="{{ route('rooms.destroy', $room) }}"
                                onsubmit="return confirm('Удалить помещение?')"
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
                    <td colspan="4" class="p-5 text-center">
                        Помещений пока нет.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $rooms->links() }}</div>

@endsection
