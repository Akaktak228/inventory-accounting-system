@extends('layouts.app')

@section('title', 'Добавление помещения')

@section('content')

    <div class="mx-auto max-w-2xl rounded-xl bg-white p-7 shadow">

        <h1 class="mb-6 text-2xl font-bold">Добавление помещения</h1>

        <form action="{{ route('rooms.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="mb-2 block font-medium">Подразделение</label>

                <select
                    name="department_id"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3"
                >
                    <option value="">Выберите подразделение</option>

                    @foreach($departments as $department)
                        <option
                            value="{{ $department->id }}"
                            @selected(old('department_id') == $department->id)
                        >
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-2 block font-medium">Название помещения</label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3"
                >
            </div>

            <div>
                <label class="mb-2 block font-medium">Расположение</label>

                <input
                    type="text"
                    name="location"
                    value="{{ old('location') }}"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3"
                >
            </div>

            <button class="rounded-lg bg-blue-600 px-5 py-3 text-white">
                Сохранить
            </button>
        </form>

    </div>

@endsection
