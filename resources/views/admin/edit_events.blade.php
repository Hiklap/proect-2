@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-5 text-center text-primary fw-bold">Редактирование мероприятия</h1>

    <div class="card shadow-sm mb-5">
        <div class="card-header bg-primary text-white fw-bold">Обновить информацию о мероприятии</div>
        <div class="card-body">
            <form action="{{ route('admin.events.update', $event->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="title" class="form-label fw-semibold">Название</label>
                    <input type="text" name="title" id="title" class="form-control border-primary" 
                           value="{{ old('title', $event->title) }}" placeholder="Введите название мероприятия" required>
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label fw-semibold">Описание</label>
                    <textarea name="description" id="description" class="form-control border-primary" rows="4" 
                              placeholder="Введите описание мероприятия" required>{{ old('description', $event->description) }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="event_date" class="form-label fw-semibold">Дата</label>
                    <input type="date" name="event_date" id="event_date" class="form-control border-primary" 
                           value="{{ old('event_date', $event->event_date) }}" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-bold">Обновить мероприятие</button>
            </form>
        </div>
    </div>

    <div class="text-center mt-3">
        <a href="{{ route('admin.events') }}" class="btn btn-secondary w-100 fw-semibold">Назад</a>
    </div>
</div>
@endsection
