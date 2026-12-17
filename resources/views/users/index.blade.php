@extends('layouts.app')

@section('title', 'Пользователи')

@section('content')

    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-3xl font-bold">Пользователи системы</h1>

        <a
            href="{{ route('users.create') }}"
            class="rounded-lg bg-blue-600 px-5 py-3 text-white hover:bg-blue-700"
        >
            Добавить пользователя
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50/80 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5 font-medium">Имя</th>
                    <th class="px-5 py-3.5 font-medium">Email</th>
                    <th class="px-5 py-3.5 font-medium">Роль</th>
                    <th class="px-5 py-3.5 font-medium">Статус</th>
                    <th class="px-5 py-3.5 text-right font-medium">Действие</th>
                </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">
                @forelse($users as $user)
                    <tr @class([
                        'transition-colors hover:bg-slate-50',
                        'bg-slate-50/40' => $user->is_blocked,
                    ])>
                        <td class="px-5 py-3.5 font-medium text-slate-900">
                            {{ $user->name }}
                        </td>

                        <td class="px-5 py-3.5 text-slate-600">
                            {{ $user->email }}
                        </td>

                        <td class="px-5 py-3.5 whitespace-nowrap">
                            @switch($user->role)
                                @case('admin')
                                    <span class="inline-flex items-center rounded-md bg-indigo-50 px-2 py-1 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-600/20">
                                        Администратор
                                    </span>
                                    @break

                                @case('chairman')
                                    <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-600/20">
                                        Председатель комиссии
                                    </span>
                                    @break

                                @default
                                    <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-1 text-xs font-medium text-slate-700 ring-1 ring-inset ring-slate-500/20">
                                        Сотрудник
                                    </span>
                            @endswitch
                        </td>

                        <td class="px-5 py-3.5 whitespace-nowrap">
                            @if($user->is_blocked)
                                <span class="inline-flex items-center gap-1.5 rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">
                                    <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                                    Заблокирован
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-md bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                    Активен
                                </span>
                            @endif
                        </td>

                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            @if($user->id !== auth()->id())
                                <form
                                    action="{{ route('users.toggle-block', $user) }}"
                                    method="POST"
                                    class="inline-block"
                                >
                                    @csrf
                                    @method('PATCH')

                                    @if($user->is_blocked)
                                        <button
                                            type="submit"
                                            class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900"
                                        >
                                            Разблокировать
                                        </button>
                                    @else
                                        <button
                                            type="submit"
                                            class="inline-flex items-center rounded-lg border border-transparent px-3 py-1.5 text-xs font-medium text-red-600 transition hover:border-red-200 hover:bg-red-50"
                                        >
                                            Заблокировать
                                        </button>
                                    @endif
                                </form>
                            @else
                                <span class="text-xs font-medium text-slate-400">
                                    Текущий аккаунт
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">
                            Пользователей нет.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="border-t border-slate-200 bg-slate-50/50 px-5 py-3.5">
                {{ $users->links() }}
            </div>
        @endif
    </div>

@endsection
