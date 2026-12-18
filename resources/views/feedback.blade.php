@extends('layouts.app')
@section('content')
<h1>{{ $title }}</h1>
<form method="POST" action="{{ route('feedback.send') }}" class="col-md-6 bg-white p-4 rounded shadow-sm">
    @csrf
    <label class="form-label" for="name">Имя</label>
    <input id="name" type="text" name="name" class="form-control mb-3" placeholder="Ваше имя">
    <label class="form-label" for="message">Сообщение</label>
    <textarea id="message" name="message" class="form-control mb-3" rows="4" placeholder="Введите сообщение" required></textarea>
    <button class="btn btn-primary">Отправить</button>
</form>
@endsection
