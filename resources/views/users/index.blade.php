@extends('layouts.app')

@section('title', 'Пользователи')

@section('content')

    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-3xl font-bold">Пользователи системы</h1>

        <a
            href="{{ route('users.create') }}"
            class="rounded-lg bg-blue-600 px-5 py-3 text-white"
        >
            Добавить пользователя
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl bg-white shadow">

        <table class="w-full text-left text-sm">

            <thead class="bg-slate-50">
            <tr>
                <th class="p-4">Имя</th>
                <th class="p-4">Email</th>
                <th class="p-4">Роль</th>
                <th class="p-4">Статус</th>
                <th class="p-4">Действие</th>
            </tr>
            </thead>

            <tbody>
            @forelse($users as $user)
                <tr class="border-t">

                    <td class="p-4">{{ $user->name }}</td>
                    <td class="p-4">{{ $user->email }}</td>

                    <td class="p-4">
                        @switch($user->role)
                            @case('admin')
                                Администратор
                                @break

                            @case('chairman')
                                Председатель комиссии
                                @break

                            @default
                                Сотрудник
                        @endswitch
                    </td>

                    <td class="p-4">
                        {{ $user->is_blocked ? 'Заблокирован' : 'Активен' }}
                    </td>

                    <td class="p-4">
                        @if($user->id !== auth()->id())

                            <form
                                action="{{ route('users.toggle-block', $user) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PATCH')

                                <button class="text-blue-600 hover:underline">
                                    {{ $user->is_blocked ? 'Разблокировать' : 'Заблокировать' }}
                                </button>
                            </form>

                        @else
                            <span class="text-slate-400">Текущий пользователь</span>
                        @endif
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-5 text-center">
                        Пользователей нет.
                    </td>
                </tr>
            @endforelse
            </tbody>

        </table>

    </div>

    <div class="mt-5">{{ $users->links() }}</div>

@endsection
