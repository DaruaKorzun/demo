@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Регистрация</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" id="registerForm">
                        @csrf

                        <div class="mb-3">
                            <label for="login" class="form-label">Логин*</label>
                            <input type="text" class="form-control @error('login') is-invalid @enderror"
                                   id="login" name="login" value="{{ old('login') }}"
                                   placeholder="Только латиница и цифры (3-20 символов)"
                                   required
                                   pattern="[a-zA-Z0-9]{3,20}"
                                   title="Только латинские буквы и цифры, от 3 до 20 символов">
                            @error('login')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Пример: user123, john_doe</small>
                        </div>

                        <div class="mb-3">
                            <label for="full_name" class="form-label">ФИО*</label>
                            <input type="text" class="form-control @error('full_name') is-invalid @enderror"
                                   id="full_name" name="full_name" value="{{ old('full_name') }}"
                                   placeholder="Только кириллица (2-50 символов)"
                                   required
                                   pattern="[А-Яа-яЁё\s]{2,50}"
                                   title="Только кириллические буквы и пробелы, от 2 до 50 символов">
                            @error('full_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Пример: Иванов Иван Иванович</small>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Телефон*</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                   id="phone" name="phone" value="{{ old('phone') }}"
                                   placeholder="8(999)123-45-67"
                                   required
                                   pattern="8\(\d{3}\)\d{3}-\d{2}-\d{2}"
                                   title="Формат: 8(999)123-45-67">
                            @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Точный формат: 8(999)123-45-67</small>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email*</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email') }}"
                                   placeholder="example@mail.ru" required>
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- ДОБАВЛЕНЫ ПОЛЯ ПАРОЛЯ -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Пароль*</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                   id="password" name="password"
                                   required
                                   minlength="8">
                            @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Минимум 8 символов</small>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Подтверждение пароля*</label>
                            <input type="password" class="form-control"
                                   id="password_confirmation" name="password_confirmation"
                                   required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
                        </div>

                        <div class="mt-3 text-center">
                            <small class="text-muted">Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript для маски телефона -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const phoneInput = document.getElementById('phone');

            phoneInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');

                if (value.length > 0) {
                    value = value.replace(/^(\d{1})(\d{0,3})(\d{0,3})(\d{0,2})(\d{0,2})/,
                        function(match, p1, p2, p3, p4, p5) {
                            let result = p1;
                            if (p2) result += '(' + p2;
                            if (p3) result += ')' + p3;
                            if (p4) result += '-' + p4;
                            if (p5) result += '-' + p5;
                            return result;
                        });
                    e.target.value = value;
                }
            });
            const testData = {
                login: 'ingamax',
                full_name: 'Иванова Инга Петровна',
                phone: '8(999)123-45-67',
                email: 'editor@copystar.ru'
            };


        });
    </script>
@endsection
