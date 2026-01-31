@extends('layouts.app')

@section('title', 'Добро пожаловать')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <div class="card">
                <div class="card-body p-5">
                    <h1 class="display-4 mb-4">Корочки.есть</h1>
                    <p class="lead mb-4">Портал онлайн-курсов дополнительного профессионального образования</p>

                    <div class="slider-container mb-5">
                        <div id="welcomeSlider" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="https://via.placeholder.com/390x200/3498db/ffffff?text=Курс+1" class="d-block w-100 slider-img" alt="Курс 1">
                                </div>
                                <div class="carousel-item">
                                    <img src="https://via.placeholder.com/390x200/2ecc71/ffffff?text=Курс+2" class="d-block w-100 slider-img" alt="Курс 2">
                                </div>
                                <div class="carousel-item">
                                    <img src="https://via.placeholder.com/390x200/e74c3c/ffffff?text=Курс+3" class="d-block w-100 slider-img" alt="Курс 3">
                                </div>
                                <div class="carousel-item">
                                    <img src="https://via.placeholder.com/390x200/f39c12/ffffff?text=Курс+4" class="d-block w-100 slider-img" alt="Курс 4">
                                </div>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#welcomeSlider" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#welcomeSlider" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        </div>
                    </div>

                    <div class="d-grid gap-3 col-md-8 mx-auto">
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-box-arrow-in-right"></i> Войти
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">
                            <i class="bi bi-person-plus"></i> Зарегистрироваться
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const carousel = new bootstrap.Carousel('#welcomeSlider', {
                    interval: 3000,
                    wrap: true
                });
            });
        </script>
    @endpush
@endsection
