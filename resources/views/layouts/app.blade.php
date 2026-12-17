<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Система инвентаризации')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

<header class="bg-blue-900 text-white shadow-lg">
    <div class="mx-auto flex w-full max-w-[1440px] items-center justify-between gap-4 px-6 py-3">


        <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="Логотип системы" class="h-12 w-12 object-contain">
            <span class="text-lg font-bold leading-tight">
                Система<br>инвентаризации
            </span>
        </a>


        <nav class="flex items-center gap-4 text- whitespace-nowrap xl:gap-6">
            <a href="{{ route('dashboard') }}" class="transition hover:text-blue-300">
                Главная
            </a>
            <a href="{{ route('inventory-sheets.index') }}" class="transition hover:text-blue-300">
                Инвентаризация
            </a>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('departments.index') }}" class="transition hover:text-blue-300">
                    Подразделения
                </a>
                <a href="{{ route('rooms.index') }}" class="transition hover:text-blue-300">
                    Помещения
                </a>
                <a href="{{ route('inventory-items.index') }}" class="transition hover:text-blue-300">
                    Имущество
                </a>
                <a href="{{ route('users.index') }}" class="transition hover:text-blue-300">
                    Пользователи
                </a>
            @endif

            @if(in_array(auth()->user()->role, ['admin', 'chairman'], true))
                <a href="{{ route('discrepancies.index') }}" class="transition hover:text-blue-300">
                    Расхождения
                </a>
            @endif
        </nav>

        <div class="flex shrink-0 items-center gap-4">
            <div class="text-right leading-tight">
                <div class="text-sm font-semibold">
                    {{ auth()->user()->name }}
                </div>
                <div class="text-xs text-slate-300">
                    {{ auth()->user()->role }}
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium transition hover:bg-red-700">
                    Выйти
                </button>
            </form>
        </div>

    </div>
</header>

<main class="mx-auto max-w-7xl px-6 py-8">

    @if(session('success'))
        <div class="mb-5 rounded-lg border border-green-200 bg-green-100 p-4 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-5 rounded-lg border border-red-200 bg-red-100 p-4 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-100 p-4 text-red-800">
            <div class="mb-2 font-semibold">Проверьте введённые данные:</div>

            <ul class="list-disc space-y-1 pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')

</main>

</body>
</html>
