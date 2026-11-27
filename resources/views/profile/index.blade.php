@extends('layouts.main')

@section('title','Личный кабинет')

@section('content')

<div class='filter-box'>
    <h3 class="filter-title">Мои данные ({{ $user->email }})</h3>
    <form action="{{ route('profile.update') }}" method="POST">
        @csrf
        <div class="filter-grid">
            <div>
                <label>Имя</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>
        
            <div>
                <label>Фамилия</label>
                <input type="text" name="surname" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>
            <div> 
                <label>Отчество</label>
                <input type="text" name="patronymic" class="form-control" value="{{ old('patronymic', $user->patronymic) }}">
            </div>
            <div>
                <label>Логин</label>
                <input type="text" name="login" class="form-control" value="{{ old('login', $user->login) }}">
            </div>
        </div>
        <button type="submit" class="btn btn-indigo">Сохранить изменения</button>    
    </form>
</div>

<h3 class="section-title">Избранное ({{ $favorites->count() }})</h3>
@if($favorites->isEmpty())
<div class="empty-box">
    <p>В избранном пока пусто</p>
</div>
@else
<div class="products-grid">
    @foreach($favorites as $fav)
    <div>
        <div class="card-body">
            <h4 class="card-title">{{ $fav->product->name }}</h4>
            <div class="current-price">
                {{ number_format($fav->product->price, 0, ',',' ') }} P
            </div>
            <a href="#" class="btn btn-purple">Открыть товар</a>
        </div>
    </div>
    @endforeach
</div>
@endif

<h3 class="section-title">Мои заказы</h3>
