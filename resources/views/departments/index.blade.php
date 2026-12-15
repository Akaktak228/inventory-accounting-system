@extends('layouts.app')

@section('title', 'Подразделения')

@section('content')

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold">Подразделения</h1>
            <p class="mt-2 text-slate-500">Список подразделений организации.</p>
        </div>

        <a
            href="{{ route('departments.create') }}"
            class="rounded-lg bg-blue-600 px-5 py-3 text-white hover:bg-blue-700"
        >
            Добавить подразделение
        </a>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow">
        <table class="w-full text-left text-sm">

            <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="p-4">Название</th>
                <th class="p-4">Описание</th>
                <th class="p-4">Количество помещений</th>
                <th class="p-4">Действия</th>
            </tr>
            </thead>

            <tbody>
            @forelse($departments as $department)
                <tr class="border-t">
                    <td class="p-4 font-medium">
                        {{ $department->name }}
                    </td>

                    <td class="p-4">
                        {{ $department->description ?: '—' }}
                    </td>

                    <td class="p-4">
                        {{ $department->rooms_count }}
                    </td>

                    <td class="p-4">
                        <div class="flex gap-3">

                            <a
                                href="{{ route('departments.edit', $department) }}"
                                class="text-blue-600 hover:underline"
                            >
                                Изменить
                            </a>

                            <form
                                action="{{ route('departments.destroy', $department) }}"
                                method="POST"
                                onsubmit="return confirm('Удалить подразделение?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button class="text-red-600 hover:underline">
                                    Удалить
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-6 text-center text-slate-500">
                        Подразделений пока нет.
                    </td>
                </tr>
            @endforelse
            </tbody>

        </table>
    </div>

    <div class="mt-5">
        {{ $departments->links() }}
    </div>

@endsection
