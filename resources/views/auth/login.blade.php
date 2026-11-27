<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
</head>
<body>
    <h2>Вход в систему</h2>
    @if($errors->any())
    <ul style="color: red;">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div>
            <label>Email:</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div><br>

        <div>
            <label>Пароль:</label><br>
            <input type="password" name="password" required>
        </div><br>
        <button type="submit">Войти</button>
</form>
<p>Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
</body>
</html>