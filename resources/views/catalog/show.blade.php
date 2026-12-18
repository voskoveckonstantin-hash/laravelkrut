@extends('layouts.app')
@section('content')
<h1>{{ $pupil['full_name'] }}</h1>
<dl class="row">
    <dt class="col-sm-3">Код</dt><dd class="col-sm-9">{{ $pupil['code'] }}</dd>
    <dt class="col-sm-3">Класс</dt><dd class="col-sm-9">{{ $pupil['school_class'] }}</dd>
    <dt class="col-sm-3">Дата рождения</dt><dd class="col-sm-9">{{ $pupil['birth_date'] }}</dd>
    <dt class="col-sm-3">Электронная почта</dt><dd class="col-sm-9">{{ $pupil['email'] }}</dd>
    <dt class="col-sm-3">Средний балл</dt><dd class="col-sm-9">{{ number_format($pupil['average_score'], 2, ',', ' ') }}</dd>
    <dt class="col-sm-3">Есть льгота</dt><dd class="col-sm-9">{{ $pupil['has_benefit'] ? 'Да' : 'Нет' }}</dd>
</dl>
<a href="{{ route('catalog.index') }}">← К списку учеников</a>
@endsection
