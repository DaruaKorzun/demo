@extends('layouts.app')

@section('title', 'Мои заявки')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Мои заявки</h4>
                    <a href="{{ route('applications.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus"></i> Новая заявка
                    </a>
                </div>
                <div class="card-body">
                    @if($applications->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-inbox display-1 text-muted"></i>
                            <h5 class="mt-3">У вас пока нет заявок</h5>
                            <p class="text-muted">Создайте свою первую заявку на обучение</p>
                            <a href="{{ route('applications.create') }}" class="btn btn-primary">
                                Создать заявку
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th>Курс</th>
                                    <th>Дата начала</th>
                                    <th>Способ оплаты</th>
                                    <th>Статус</th>
                                    <th>Действия</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($applications as $application)
                                    <tr>
                                        <td>{{ $application->course->name }}</td>
                                        <td>{{ $application->start_date->format('d.m.Y') }}</td>
                                        <td>{{ $application->payment_method_text }}</td>
                                        <td>
                                        <span class="status-badge status-{{ $application->status }}">
                                            {{ $application->status_text }}
                                        </span>
                                        </td>
                                        <td>
                                            @if($application->canAddReview())
                                                <button type="button" class="btn btn-sm btn-success"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#reviewModal{{ $application->id }}">
                                                    <i class="bi bi-star"></i> Отзыв
                                                </button>
                                            @endif
                                        </td>
                                    </tr>

                                    <!-- Модальное окно отзыва -->
                                    @if($application->canAddReview())
                                        <div class="modal fade" id="reviewModal{{ $application->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Оставить отзыв</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form method="POST" action="{{ route('applications.review', $application) }}">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label class="form-label">Оценка курса</label>
                                                                <div>
                                                                    @for($i = 1; $i <= 5; $i++)
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input" type="radio"
                                                                                   name="rating" id="rating{{ $application->id }}{{ $i }}"
                                                                                   value="{{ $i }}" required>
                                                                            <label class="form-check-label" for="rating{{ $application->id }}{{ $i }}">
                                                                                {{ $i }} <i class="bi bi-star"></i>
                                                                            </label>
                                                                        </div>
                                                                    @endfor
                                                                </div>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="comment{{ $application->id }}" class="form-label">Комментарий</label>
                                                                <textarea class="form-control" id="comment{{ $application->id }}"
                                                                          name="comment" rows="3"
                                                                          placeholder="Ваш отзыв о курсе" required></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                                                            <button type="submit" class="btn btn-primary">Отправить отзыв</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{ $applications->links() }}
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
