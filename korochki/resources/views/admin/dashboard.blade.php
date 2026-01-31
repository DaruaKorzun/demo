@extends('layouts.app')

@section('title', 'Панель администратора')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Управление заявками</h4>
                    <form method="GET" class="d-flex">
                        <select name="status" class="form-select me-2" onchange="this.form.submit()">
                            @foreach($statuses as $value => $label)
                                <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <div class="card-body">
                    @if($applications->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-inbox display-1 text-muted"></i>
                            <h5 class="mt-3">Нет заявок</h5>
                            <p class="text-muted">Заявки по выбранному фильтру отсутствуют</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Пользователь</th>
                                    <th>Курс</th>
                                    <th>Дата начала</th>
                                    <th>Способ оплаты</th>
                                    <th>Статус</th>
                                    <th>Дата создания</th>
                                    <th>Действия</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($applications as $application)
                                    <tr>
                                        <td>{{ $application->id }}</td>
                                        <td>{{ $application->user->full_name }}</td>
                                        <td>{{ $application->course->name }}</td>
                                        <td>{{ $application->start_date->format('d.m.Y') }}</td>
                                        <td>{{ $application->payment_method_text }}</td>
                                        <td>
                                        <span class="status-badge status-{{ $application->status }}">
                                            {{ $application->status_text }}
                                        </span>
                                        </td>
                                        <td>{{ $application->created_at->format('d.m.Y H:i') }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                        type="button" data-bs-toggle="dropdown">
                                                    Изменить статус
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <form method="POST"
                                                              action="{{ route('admin.applications.update-status', $application) }}">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="new">
                                                            <button type="submit" class="dropdown-item">
                                                                Новая
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form method="POST"
                                                              action="{{ route('admin.applications.update-status', $application) }}">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="in_progress">
                                                            <button type="submit" class="dropdown-item">
                                                                Идет обучение
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form method="POST"
                                                              action="{{ route('admin.applications.update-status', $application) }}">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="completed">
                                                            <button type="submit" class="dropdown-item">
                                                                Обучение завершено
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{ $applications->appends(request()->query())->links() }}
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
