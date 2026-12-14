<?php
include 'header.html';

// значения для повторного заполнения формы (передаются ссылкой «Заполнить снова»)
$name   = $_GET['name']   ?? '';
$email  = $_GET['email']  ?? '';
$source = $_GET['source'] ?? 'ads';
?>
    <main>
        <h1>Форма обратной связи</h1>
        <form action="home.php" method="post" enctype="multipart/form-data">
            <label for="name">ФИО</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>

            <label for="email">Ваш e-mail</label>
            <input type="email" id="email" name="email" placeholder="example@mail.ru" value="<?php echo htmlspecialchars($email); ?>" required>

            <label for="category">Тема обращения</label>
            <select id="category" name="category">
                <option value="propose">Предложение</option>
                <option value="complaint">Жалоба</option>
            </select>

            <label for="message">Сообщение</label>
            <textarea id="message" name="message" rows="6" required></textarea>

            <label for="attachment">Вложение</label>
            <input type="file" id="attachment" name="attachment">

            <label>Откуда узнали о нас</label>
            <div class="options">
                <label><input type="radio" name="source" value="ads" <?php if ($source != 'friends') echo 'checked'; ?>> Реклама из интернета</label>
                <label><input type="radio" name="source" value="friends" <?php if ($source == 'friends') echo 'checked'; ?>> Рассказали друзья</label>
            </div>

            <label>Согласие</label>
            <div class="options">
                <label><input type="checkbox" name="agree" required> Даю согласие на обработку данных</label>
            </div>

            <span></span>
            <div><button type="submit">Отправить</button></div>
        </form>
    </main>
</body>
</html>
