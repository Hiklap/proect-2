@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1 class="text-center text-primary mb-4">Регистрация</h1>
            
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <form action="{{ route('register') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold">Имя</label>
                            <input type="text" name="name" id="name" class="form-control border-primary" required>
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" id="email" class="form-control border-primary" required>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">Пароль</label>
                            <input type="password" name="password" id="password" class="form-control border-primary" required>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold">Подтверждение пароля</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control border-primary" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold">Зарегистрироваться</button>
                    </form>
                </div>
            </div>

            <div class="text-center mt-3">
                <p class="text-muted">Уже есть аккаунт? <a href="{{ route('login') }}" class="text-primary fw-semibold">Войти</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
