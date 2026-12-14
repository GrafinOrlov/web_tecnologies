<?php
// верные значения, с которыми сравниваются данные формы
$right_login = 'admin';
$right_password = '12345';

$message = '';
if (isset($_POST['login'])) {
    if ($_POST['login'] === $right_login && $_POST['password'] === $right_password) {
        $message = '<p class="ok">Авторизация прошла успешно!</p>';
    } else {
        $message = '<p class="error">Неверный логин или пароль</p>';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image: url("https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=1600");
            background-size: cover;
            background-position: center;
        }
        form {
            width: 320px;
            padding: 30px;
            background-color: rgba(255, 255, 255, 0.92);
            border-radius: 10px;
        }
        h1 {
            text-align: center;
            color: #1b3a52;
            margin-top: 0;
        }
        label {
            display: block;
            margin-top: 15px;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #999;
            border-radius: 5px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            background-color: #1b6a96;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 12px;
            margin-top: 20px;
            font-family: inherit;
            cursor: pointer;
        }
        button:hover {
            background-color: #1b3a52;
        }
        .ok {
            color: green;
            text-align: center;
        }
        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
    <form action="login.php" method="post">
        <h1>Вход</h1>
        <?php echo $message; ?>

        <label for="login">Логин</label>
        <input type="text" id="login" name="login" required>

        <label for="password">Пароль</label>
        <input type="password" id="password" name="password" required>

        <label>
            <input type="checkbox" name="remember">
            Запомнить меня
        </label>

        <button type="submit">Войти</button>
    </form>
</body>
</html>
