@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $newsItem->title }}</h1>
    <p><strong>Дата публикации:</strong> {{ \Carbon\Carbon::parse($newsItem->publish_date)->format('d.m.Y') }}</p>
    <p>{{ $newsItem->content }}</p>
    <a href="{{ route('news.list') }}" class="btn btn-secondary">Назад к списку новостей</a>
</div>
@endsection
