@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4 text-center text-primary fw-bold">Новости</h1>

    @if($news->isEmpty())
        <div class="d-flex flex-column align-items-center justify-content-center py-5">
            <div class="bg-light rounded-circle p-4 mb-3" style="width: 80px; height: 80px;">
                <i class="bi bi-newspaper text-secondary" style="font-size: 2rem;"></i>
            </div>
            <h5 class="text-secondary fw-bold">Новостей пока нет</h5>
            <p class="text-muted">Следите за обновлениями. Скоро появятся интересные материалы!</p>
        </div>
    @else
        <div class="row g-4">
            @foreach($news as $item)
            <div class="col-md-3">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-dark fw-bold">{{ $item->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($item->content, 80) }}</p>
                        <p class="mt-auto text-secondary"><strong>Дата публикации:</strong> {{ \Carbon\Carbon::parse($item->publish_date)->format('d.m.Y') }}</p>
                        <a href="{{ route('news.show', $item->id) }}" class="btn btn-outline-primary btn-sm mt-2">Читать</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $news->links('pagination::bootstrap-4') }}
        </div>
    @endif
</div>
@endsection
