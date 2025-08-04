@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4 text-center text-primary fw-bold">Актуальные мероприятия</h1>

    @if($events->isEmpty())
        <div class="d-flex flex-column align-items-center justify-content-center py-5">
            <div class="bg-light rounded-circle p-4 mb-3" style="width: 80px; height: 80px;">
                <i class="bi bi-calendar-x text-danger" style="font-size: 2rem;"></i>
            </div>
            <h5 class="text-secondary fw-bold">Нет актуальных мероприятий</h5>
            <p class="text-muted">Проверьте позже. Мы готовим для вас новые события!</p>
        </div>
    @else
        <div class="row g-4">
            @foreach($events as $event)
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-primary fw-bold">{{ $event->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($event->description, 100) }}</p>
                        <p class="mt-auto text-secondary"><strong>Дата:</strong> {{ \Carbon\Carbon::parse($event->event_date)->format('d.m.Y') }}</p>
                        <a href="{{ route('events.show', $event->id) }}" class="btn btn-outline-primary btn-sm mt-2">Подробнее</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $events->links('pagination::bootstrap-4') }}
        </div>
    @endif
</div>
@endsection
