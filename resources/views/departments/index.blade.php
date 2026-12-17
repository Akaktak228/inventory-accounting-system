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

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50/80 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5 font-medium">Название</th>
                    <th class="px-5 py-3.5 font-medium">Описание</th>
                    <th class="px-5 py-3.5 text-right font-medium">Помещений</th>
                    <th class="px-5 py-3.5 text-right font-medium">Действия</th>
                </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">
                @forelse($departments as $department)
                    <tr class="transition-colors hover:bg-slate-50">
                        <td class="px-5 py-3.5 font-medium text-slate-900">
                            {{ $department->name }}
                        </td>

                        <td class="max-w-md px-5 py-3.5 text-slate-600">
                            @if($department->description)
                                <span class="line-clamp-2">{{ $department->description }}</span>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>

                        <td class="px-5 py-3.5 text-right font-medium tabular-nums text-slate-700">
                            {{ $department->rooms_count }}
                        </td>

                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-2">
                                <a
                                    href="{{ route('departments.edit', $department) }}"
                                    class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900"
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
                        <td colspan="4" class="px-5 py-10 text-center text-sm text-slate-500">
                            Подразделений пока нет.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($departments->hasPages())
            <div class="border-t border-slate-200 bg-slate-50/50 px-5 py-3.5">
                {{ $departments->links() }}
            </div>
        @endif
    </div>

@endsection
