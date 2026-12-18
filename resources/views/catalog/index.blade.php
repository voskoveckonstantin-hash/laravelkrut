@extends('layouts.app')
@section('content')
<h1>{{ $title }}</h1>

<form method="GET" action="{{ route('catalog.index') }}" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="ФИО ученика">
    </div>
    <div class="col-md-4">
        <select name="sort" class="form-select">
            <option value="full_name" @selected($sort === 'full_name')>По Ф И О</option>
            <option value="birth_date" @selected($sort === 'birth_date')>По дате рождениия</option>
            <option value="average_score" @selected($sort === 'average_score')>По среднему баллу</option>
        </select>
    </div>
    <div class="col-md-3"><button class="btn btn-secondary">Найти</button></div>
</form>

<table class="table table-striped table-bordered bg-white">
    <thead class="table-dark">
        <tr><th>№</th><th>ФИО</th><th>Класс</th><th>Дата рождения</th><th>Средний балл</th><th>Льгота</th></tr>
    </thead>
    <tbody>
    @forelse ($pupils as $pupil)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td><a href="{{ route('catalog.show', ['id' => $pupil['id']]) }}">{{ $pupil['full_name'] }}</a></td>
            <td><a href="{{ route('catalog.class', ['schoolClass' => $pupil['school_class']]) }}">{{ $pupil['school_class'] }}</a></td>
            <td>{{ $pupil['birth_date'] }}</td>
            <td>{{ number_format($pupil['average_score'], 2, ',', ' ') }}</td>
            <td>{{ $pupil['has_benefit'] ? 'Да' : 'Нет' }}</td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-muted">Ничего не найдено.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection
