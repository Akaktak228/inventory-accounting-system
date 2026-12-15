@extends('layouts.app')

@section('title', 'Редактирование подразделения')

@section('content')

    <div class="mx-auto max-w-2xl rounded-xl bg-white p-7 shadow">

        <h1 class="mb-6 text-2xl font-bold">
            Редактирование подразделения
        </h1>

        <form
            action="{{ route('departments.update', $department) }}"
            method="POST"
            class="space-y-5"
        >
            @csrf
            @method('PUT')

            <div>
                <label class="mb-2 block font-medium">Название подразделения</label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $department->name) }}"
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
                >{{ old('description', $department->description) }}</textarea>
            </div>

            <button class="rounded-lg bg-blue-600 px-5 py-3 text-white">
                Сохранить изменения
            </button>

            <a href="{{ route('departments.index') }}" class="ml-3 text-slate-600">
                Отмена
            </a>
        </form>

    </div>

@endsection
