@extends('layouts.app')

@section('title', 'Добавление пользователя')

@section('content')

    <div class="mx-auto max-w-2xl rounded-xl bg-white p-7 shadow">

        <h1 class="mb-6 text-2xl font-bold">Добавление пользователя</h1>

        <form action="{{ route('users.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="mb-2 block font-medium">ФИО</label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="w-full rounded-lg border px-4 py-3"
                >
            </div>

            <div>
                <label class="mb-2 block font-medium">Email</label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="w-full rounded-lg border px-4 py-3"
                >
            </div>

            <div>
                <label class="mb-2 block font-medium">Пароль</label>

                <input
                    type="password"
                    name="password"
                    required
                    minlength="8"
                    class="w-full rounded-lg border px-4 py-3"
                >
            </div>

            <div>
                <label class="mb-2 block font-medium">Повторите пароль</label>

                <input
                    type="password"
                    name="password_confirmation"
                    required
                    class="w-full rounded-lg border px-4 py-3"
                >
            </div>

            <div>
                <label class="mb-2 block font-medium">Роль</label>

                <select name="role" required class="w-full rounded-lg border px-4 py-3">
                    <option value="employee">Сотрудник</option>
                    <option value="chairman">Председатель комиссии</option>
                    <option value="admin">Администратор</option>
                </select>
            </div>

            <button class="rounded-lg bg-blue-600 px-5 py-3 text-white">
                Создать пользователя
            </button>

        </form>

    </div>

@endsection
