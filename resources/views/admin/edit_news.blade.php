@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-5 text-center text-primary fw-bold">Редактирование новости</h1>

    <div class="card shadow-sm mb-5">
        <div class="card-header bg-primary text-white fw-bold">Обновить новость</div>
        <div class="card-body">
            <form action="{{ route('admin.news.update', $news->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="title" class="form-label fw-semibold">Заголовок</label>
                    <input type="text" name="title" id="title" class="form-control border-primary" 
                           value="{{ old('title', $news->title) }}" placeholder="Введите заголовок новости" required>
                </div>

                <div class="mb-4">
                    <label for="content" class="form-label fw-semibold">Содержимое</label>
                    <textarea name="content" id="content" class="form-control border-primary" rows="4" 
                              placeholder="Введите текст новости" required>{{ old('content', $news->content) }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="publish_date" class="form-label fw-semibold">Дата публикации</label>
                    <input type="date" name="publish_date" id="publish_date" class="form-control border-primary" 
                           value="{{ old('publish_date', $news->publish_date->toDateString()) }}" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-bold">Обновить новость</button>
            </form>
        </div>
    </div>

    <div class="text-center mt-3">
        <a href="{{ route('admin.news') }}" class="btn btn-secondary w-100 fw-semibold">Назад</a>
    </div>
</div>
@endsection
