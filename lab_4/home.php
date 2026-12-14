<?php
include 'header.html';
?>
    <main>
<?php
if (isset($_POST['name'])) {
    echo '<h1>Здравствуйте, ' . htmlspecialchars($_POST['name']) . '!</h1>';

    // тип обращения определяется значением селектора
    if ($_POST['category'] == 'propose') {
        echo '<p>Спасибо за ваше предложение:</p>';
    } else {
        echo '<p>Мы рассмотрим вашу жалобу:</p>';
    }
    echo '<textarea readonly rows="6">' . htmlspecialchars($_POST['message']) . '</textarea>';

    // файл при отправке формы попадает в массив $_FILES
    if (!empty($_FILES['attachment']['name'])) {
        echo '<p>Вы приложили следующий файл: ' . htmlspecialchars($_FILES['attachment']['name']) . '</p>';
    }

    // ссылка «Заполнить снова» передаёт ФИО, e-mail и источник через GET
    echo '<a class="btn" href="index.php?name=' . urlencode($_POST['name'])
    . '&amp;email=' . urlencode($_POST['email'])
    . '&amp;source=' . urlencode($_POST['source']) . '">Заполнить снова</a>';
} else {
    echo '<h1>Данные не получены</h1>';
    echo '<p>Сначала заполните форму обратной связи.</p>';
    echo '<a class="btn" href="index.php">К форме</a>';
}
?>
    </main>
</body>
</html>
