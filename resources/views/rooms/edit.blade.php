@extends('layouts.app')

@section('title', 'Редактирование помещения')

@section('content')

    <div class="mx-auto max-w-2xl rounded-xl bg-white p-7 shadow">

        <h1 class="mb-6 text-2xl font-bold">Редактирование помещения</h1>

        <form action="{{ route('rooms.update', $room) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-2 block font-medium">Подразделение</label>

                <select name="department_id" required class="w-full rounded-lg border px-4 py-3">
                    @foreach($departments as $department)
                        <option
                            value="{{ $department->id }}"
                            @selected(old('department_id', $room->department_id) == $department->id)
                        >
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-2 block font-medium">Название</label>

                <input
                    name="name"
                    value="{{ old('name', $room->name) }}"
                    required
                    class="w-full rounded-lg border px-4 py-3"
                >
            </div>

            <div>
                <label class="mb-2 block font-medium">Расположение</label>

                <input
                    name="location"
                    value="{{ old('location', $room->location) }}"
                    class="w-full rounded-lg border px-4 py-3"
                >
            </div>

            <button class="rounded-lg bg-blue-600 px-5 py-3 text-white">
                Сохранить изменения
            </button>
        </form>

    </div>

@endsection
