@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-5 text-center text-primary fw-bold">Управление мероприятиями</h1>

    <div class="card shadow-sm mb-5">
        <div class="card-header bg-primary text-white fw-bold">Добавить новое мероприятие</div>
        <div class="card-body">
            <form action="{{ route('admin.events.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="title" class="form-label fw-semibold">Название</label>
                    <input type="text" name="title" id="title" class="form-control border-primary" placeholder="Введите название мероприятия" required>
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label fw-semibold">Описание</label>
                    <textarea name="description" id="description" class="form-control border-primary" rows="4" placeholder="Введите описание мероприятия" required></textarea>
                </div>

                <div class="mb-4">
                    <label for="event_date" class="form-label fw-semibold">Дата</label>
                    <input type="date" name="event_date" id="event_date" class="form-control border-primary" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-bold">Добавить мероприятие</button>
            </form>
        </div>
    </div>

<h2 class="text-center text-secondary fw-bold mb-4">Текущие мероприятия</h2>
@if($events->isEmpty())
        <div class="d-flex flex-column align-items-center justify-content-center py-5">
            <div class="bg-light rounded-circle p-4 mb-3" style="width: 80px; height: 80px;">
                <i class="bi bi-calendar-x text-danger" style="font-size: 2rem;"></i>
            </div>
            <h5 class="text-secondary fw-bold">Мероприятия отсутствуют</h5>
            <p class="text-muted">На данный момент мероприятий нет. Следите за обновлениями!</p>
        </div>
@else
    <div class="row">
        @foreach($events as $event)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-primary fw-bold">{{ $event->title }}</h5>
                    <p class="card-text text-muted flex-grow-1">{{ Str::limit($event->description, 100) }}</p>
                    <p class="mb-3">
                        <strong>Дата:</strong> 
                        <span class="text-secondary">{{ \Carbon\Carbon::parse($event->event_date)->format('d.m.Y') }}</span>
                    </p>
                    <div class="d-flex justify-content-between mt-auto">
                        <a href="{{ route('admin.events.edit', $event->id) }}" class="btn btn-outline-warning btn-sm">Редактировать</a>
                        <form action="{{ route('admin.events.delete', $event->id) }}" method="POST" onsubmit="return confirm('Удалить мероприятие?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Удалить</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif

</div>
@endsection
