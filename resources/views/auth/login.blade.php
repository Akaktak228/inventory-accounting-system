<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Вход в систему</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-slate-100 px-4">

<div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-xl">

    <div class="mb-7 text-center">
        <h1 class="text-2xl font-bold text-slate-900">
            Система инвентаризации
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Войдите в свою учётную запись
        </p>
    </div>

    @if($errors->any())
        <div class="mb-4 rounded-lg bg-red-100 p-3 text-sm text-red-700">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="mb-2 block text-sm font-medium">
                Электронная почта
            </label>

            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500"
                placeholder="Введите email"
            >
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium">
                Пароль
            </label>

            <input
                type="password"
                name="password"
                required
                class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500"
                placeholder="Введите пароль"
            >
        </div>

        <button
            type="submit"
            class="w-full rounded-lg bg-blue-600 py-3 font-semibold text-white hover:bg-blue-700"
        >
            Войти
        </button>
    </form>

</div>

</body>
</html>
