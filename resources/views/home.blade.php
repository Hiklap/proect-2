@extends('layouts.app')

@section('content')
<div class="container">
    <div class="text-center mb-5">
        <h1 class="display-4 text-dark fw-bold">
            Добро пожаловать, {{ Auth::user()->name ?? 'Гость' }}!
        </h1>
        <p class="lead text-muted">Исследуйте наши события и последние новости.</p>
    </div>
    <hr><hr>
    <h2 class="mb-4 text-center text-primary">Афиша мероприятий</h2>
    @if($events->isEmpty())
        <div class="d-flex flex-column align-items-center justify-content-center py-5">
            <div class="bg-light rounded-circle p-4 mb-3" style="width: 80px; height: 80px;">
                <i class="bi bi-calendar-x text-danger" style="font-size: 2rem;"></i>
            </div>
            <h5 class="text-secondary fw-bold">Мероприятия отсутствуют</h5>
            <p class="text-muted">На данный момент мероприятий нет. Следите за обновлениями!</p>
        </div>
    @else
        <div class="row g-4">
            @foreach($events as $event)
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5 class="card-title text-primary fw-bold">{{ $event->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($event->description, 100) }}</p>
                        <p class="text-secondary"><strong>Дата:</strong> {{ \Carbon\Carbon::parse($event->event_date)->format('d.m.Y') }}</p>
                        <a href="{{ route('events.show', $event->id) }}" class="btn btn-primary btn-sm">Подробнее</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
        <hr><hr>
        
    <h2 class="mt-5 mb-4 text-center text-primary">Последние новости</h2>

@if($news->isEmpty())
    <div class="d-flex flex-column align-items-center justify-content-center py-5">
        <div class="bg-light rounded-circle p-4 mb-3" style="width: 80px; height: 80px;">
            <i class="bi bi-info-circle text-primary" style="font-size: 2rem;"></i>
        </div>
        <h5 class="text-secondary fw-bold">Пока нет новостей</h5>
        <p class="text-muted">Мы работаем над созданием нового контента. Загляните позже!</p>
    </div>
@else
    <div class="row g-4">
        @foreach($news as $item)
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title text-dark fw-bold">{{ $item->title }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($item->content, 80) }}</p>
                    <a href="{{ route('news.show', $item->id) }}" class="btn btn-secondary btn-sm">Читать</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif

</div>
@endsection
