<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
</head>
<body>
    <h2>Регистрация</h2>

    @if ($errors->any())
    <ul style="color: red;">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div>
            <label>Имя:</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div><br>
        <div>
            <label>Email:</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div><br>
        <div>
        <label>Пароль(минимум 6 символов!!):</label><br>
        <input type="password" name="password" required>
        </div><br>
        <div>
            <label> Введите пароль еще раз:</label><br>
            <input type="password" name="password_confirmation">
        </div><br>
        <button type="submit">Зарегистрироваться</button>
    </form>
    <p>Уже есть аккаунт?<a href="{{ route('login') }}">Войти</a></p>
</body>
</html>