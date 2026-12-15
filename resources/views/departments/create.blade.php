@extends('layouts.app')

@section('title', 'Добавление подразделения')

@section('content')

    <div class="mx-auto max-w-2xl rounded-xl bg-white p-7 shadow">

        <h1 class="mb-6 text-2xl font-bold">
            Добавление подразделения
        </h1>

        <form action="{{ route('departments.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="mb-2 block font-medium">Название подразделения</label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3"
                >
            </div>

            <div>
                <label class="mb-2 block font-medium">Описание</label>

                <textarea
                    name="description"
                    rows="4"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3"
                >{{ old('description') }}</textarea>
            </div>

            <div class="flex gap-3">
                <button class="rounded-lg bg-blue-600 px-5 py-3 text-white hover:bg-blue-700">
                    Сохранить
                </button>

                <a href="{{ route('departments.index') }}" class="rounded-lg bg-slate-200 px-5 py-3">
                    Отмена
                </a>
            </div>
        </form>

    </div>

@endsection
