@extends('layouts.app')

@section('title', 'Создание ведомости')

@section('content')

    <div class="mx-auto max-w-2xl rounded-xl bg-white p-7 shadow">

        <h1 class="mb-2 text-2xl font-bold">
            Создание инвентаризационной ведомости
        </h1>

        <p class="mb-6 text-slate-500">
            После сохранения система автоматически добавит в ведомость учтённое имущество.
        </p>

        <form
            action="{{ route('inventory-sheets.store') }}"
            method="POST"
            class="space-y-5"
        >
            @csrf

            <div>
                <label class="mb-2 block font-medium">Номер ведомости</label>

                <input
                    type="text"
                    name="number"
                    value="{{ old('number', 'INV-' . date('Ymd-His')) }}"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3"
                >
            </div>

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
                <label class="mb-2 block font-medium">
                    Помещение
                </label>

                <select
                    name="room_id"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3"
                >

                    <option value="">Все помещения подразделения</option>

                    @foreach($rooms as $room)
                        <option
                            value="{{ $room->id }}"
                            @selected(old('room_id') == $room->id)
                        >
                            {{ $room->department->name }} — {{ $room->name }}
                        </option>
                    @endforeach
                </select>

                <p class="mt-2 text-xs text-slate-500">
                    При выборе конкретного помещения будут добавлены только объекты этого помещения.
                </p>
            </div>

            <button class="rounded-lg bg-blue-600 px-5 py-3 font-semibold text-white">
                Создать ведомость
            </button>

        </form>

    </div>

@endsection
