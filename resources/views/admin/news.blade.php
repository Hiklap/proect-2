@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-5 text-center text-primary fw-bold">Управление новостями</h1>

    <div class="card shadow-sm mb-5">
        <div class="card-header bg-primary text-white fw-bold">Добавить новую новость</div>
        <div class="card-body">
            <form action="{{ route('admin.news.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="title" class="form-label fw-semibold">Заголовок</label>
                    <input type="text" name="title" id="title" class="form-control border-primary" placeholder="Введите заголовок новости" required>
                </div>

                <div class="mb-4">
                    <label for="content" class="form-label fw-semibold">Содержимое</label>
                    <textarea name="content" id="content" class="form-control border-primary" rows="4" placeholder="Введите содержимое новости" required></textarea>
                </div>

                <div class="mb-4">
                    <label for="publish_date" class="form-label fw-semibold">Дата публикации</label>
                    <input type="date" name="publish_date" id="publish_date" class="form-control border-primary" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-bold">Добавить новость</button>
            </form>
        </div>
    </div>

    <h2 class="text-center text-secondary fw-bold mb-4">Существующие новости</h2>
    @if($news->isEmpty())
        <div class="d-flex flex-column align-items-center justify-content-center py-5">
            <div class="bg-light rounded-circle p-4 mb-3" style="width: 80px; height: 80px;">
                <i class="bi bi-newspaper-x text-danger" style="font-size: 2rem;"></i>
            </div>
            <h5 class="text-secondary fw-bold">Новости отсутствуют</h5>
            <p class="text-muted">На данный момент новостей нет. Следите за обновлениями!</p>
        </div>
    @else
        <div class="row">
            @foreach($news as $item)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-primary fw-bold">{{ $item->title }}</h5>
                        <p class="card-text text-muted flex-grow-1">{{ Str::limit($item->content, 100) }}</p>
                        <p class="mb-3">
                            <strong>Дата публикации:</strong>
                            <span class="text-secondary">{{ \Carbon\Carbon::parse($item->publish_date)->format('d.m.Y') }}</span>
                        </p>
                        <div class="d-flex justify-content-between mt-auto">
                            <a href="{{ route('admin.news.edit', $item->id) }}" class="btn btn-outline-warning btn-sm">Редактировать</a>
                            <form action="{{ route('admin.news.delete', $item->id) }}" method="POST" onsubmit="return confirm('Удалить эту новость?');">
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
