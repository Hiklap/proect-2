@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1 class="text-center text-primary mb-4">Вход</h1>

            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <form action="{{ route('login') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" id="email" class="form-control border-primary" required>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">Пароль</label>
                            <input type="password" name="password" id="password" class="form-control border-primary" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold">Войти</button>
                    </form>
                </div>
            </div>

            <div class="text-center mt-3">
                <p class="text-muted">Еще нет аккаунта? <a href="{{ route('register') }}" class="text-primary fw-semibold">Зарегистрироваться</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
