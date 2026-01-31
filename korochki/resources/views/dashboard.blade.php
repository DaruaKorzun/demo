@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('content')
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Добро пожаловать, {{ auth()->user()->full_name }}!</h4>
                    <p class="card-text">Выберите действие в меню выше или воспользуйтесь быстрыми ссылками ниже.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Наши курсы</h5>
                </div>
                <div class="card-body">
                    <div id="dashboardSlider" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="{{ asset('images/алгоритмизация.jpg') }}"
                                     class="d-block w-100 slider-img" alt="Алгоритмизация">
                                <div class="carousel-caption d-none d-md-block">
                                    <h5 style="color: #1a202c">Основы алгоритмизации</h5>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img src="{{ asset('images/веб-дизайн.jpg') }}"
                                     class="d-block w-100 slider-img" alt="Веб-дизайн">
                                <div class="carousel-caption d-none d-md-block">
                                    <h5 style="color: #1a202c">Основы веб-дизайна</h5>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img src="{{ asset('images/базы данных.jpg') }}"
                                     class="d-block w-100 slider-img" alt="Базы данных">
                                <div class="carousel-caption d-none d-md-block">
                                    <h5 style="color: aquamarine">Проектирование БД</h5>
                                </div>
                            </div>
                            </div>
                        </div>
                            <div class="carousel-item">
                                <img src="https://via.placeholder.com/390x200/f39c12/ffffff?text=Новые+курсы"
                                     class="d-block w-100 slider-img" alt="Новые курсы">
                                <div class="carousel-caption d-none d-md-block">
                                    <h5>Скоро новые курсы!</h5>
                                </div>
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#dashboardSlider" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#dashboardSlider" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-plus-circle display-4 text-primary mb-3"></i>
                    <h5>Новая заявка</h5>
                    <p class="card-text">Подайте заявку на обучение по выбранному курсу</p>
                    <a href="{{ route('applications.create') }}" class="btn btn-primary">
                        Создать заявку
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-list-check display-4 text-success mb-3"></i>
                    <h5>Мои заявки</h5>
                    <p class="card-text">Просмотр и управление вашими заявками</p>
                    <a href="{{ route('applications.index') }}" class="btn btn-success">
                        Посмотреть заявки
                    </a>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const carousel = new bootstrap.Carousel('#dashboardSlider', {
                    interval: 3000,
                    wrap: true
                });
            });
        </script>
    @endpush
@endsection
