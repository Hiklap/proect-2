@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $event->title }}</h1>
    <p><strong>Дата:</strong> {{ \Carbon\Carbon::parse($event->event_date)->format('d.m.Y') }}</p>
    <p>{{ $event->description }}</p>
    <a href="{{ route('events.list') }}" class="btn btn-secondary">Назад к списку мероприятий</a>
</div>
@endsection
