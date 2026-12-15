@extends('layouts.app')

@section('title', 'Добавление имущества')

@section('content')

    <div class="mx-auto max-w-2xl rounded-xl bg-white p-7 shadow">

        <h1 class="mb-6 text-2xl font-bold">Добавление имущества</h1>

        <form action="{{ route('inventory-items.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="mb-2 block font-medium">Инвентарный номер</label>

                <input
                    name="inventory_number"
                    value="{{ old('inventory_number') }}"
                    required
                    class="w-full rounded-lg border px-4 py-3"
                    placeholder="Например, INV-006"
                >
            </div>

            <div>
                <label class="mb-2 block font-medium">Наименование</label>

                <input
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="w-full rounded-lg border px-4 py-3"
                >
            </div>

            <div>
                <label class="mb-2 block font-medium">Описание</label>

                <textarea
                    name="description"
                    rows="3"
                    class="w-full rounded-lg border px-4 py-3"
                >{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="mb-2 block font-medium">Помещение</label>

                <select name="room_id" required class="w-full rounded-lg border px-4 py-3">
                    <option value="">Выберите помещение</option>

                    @foreach($rooms as $room)
                        <option
                            value="{{ $room->id }}"
                            @selected(old('room_id') == $room->id)
                        >
                            {{ $room->department->name }} — {{ $room->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-2 block font-medium">Состояние</label>

                <select name="condition" required class="w-full rounded-lg border px-4 py-3">
                    <option value="good">Исправно</option>
                    <option value="needs_repair">Требуется ремонт</option>
                    <option value="unusable">Непригодно</option>
                </select>
            </div>

            <button class="rounded-lg bg-blue-600 px-5 py-3 text-white">
                Сохранить имущество
            </button>
        </form>

    </div>

@endsection
