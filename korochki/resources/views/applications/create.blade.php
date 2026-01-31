@extends('layouts.app')

@section('title', 'Новая заявка')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Формирование заявки на обучение</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('applications.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="course_id" class="form-label">Наименование курса*</label>
                            <select class="form-select @error('course_id') is-invalid @enderror"
                                    id="course_id" name="course_id" required>
                                <option value="">Выберите курс</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}"
                                        {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                        {{ $course->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('course_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="start_date" class="form-label">Желаемая дата начала обучения*</label>
                            <input type="text" class="form-control @error('start_date') is-invalid @enderror"
                                   id="start_date" name="start_date" value="{{ old('start_date') }}"
                                   placeholder="ДД.ММ.ГГГГ" required>
                            @error('start_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Формат: ДД.ММ.ГГГГ</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Способ оплаты*</label>
                            <div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method"
                                           id="cash" value="cash"
                                           {{ old('payment_method') == 'cash' ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="cash">
                                        Наличными
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method"
                                           id="phone_transfer" value="phone_transfer"
                                        {{ old('payment_method') == 'phone_transfer' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="phone_transfer">
                                        Переводом по номеру телефона
                                    </label>
                                </div>
                            </div>
                            @error('payment_method')
                            <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-send"></i> Отправить заявку
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
