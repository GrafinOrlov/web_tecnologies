<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Лабораторная работа № 9, вариант 6 — Орлов Архип, группа 251-361</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <img src="Mospolytech.svg" width="64" height="64" alt="Логотип университета">
        <div>
            <h1>Лабораторная работа № 9, вариант 6</h1>
            <p>Орлов Архип, группа 251-361</p>
        </div>
    </header>
    <main>
        <div class="container">
        <section class="card">
            <h2>Вариант № 6 — вычисляемая функция</h2>
            <div class="formula">
                <span class="fname">f(x) =</span>
                <span class="brace" aria-hidden="true">{</span>
                <div class="cases">
                    <span>x<sup>2</sup> · 0.33 + 4</span><span>при x ≤ 10</span>
                    <span>18 · x − 3</span><span>при 10 &lt; x &lt; 20</span>
                    <span><span class="frac"><span>1</span><span class="den">x · 0.1 − 2</span></span></span><span>при x ≥ 20</span>
                </div>
            </div>
            <p class="note">Значение округляется до 3 знаков после запятой. При делении на ноль (x = 20) выводится <code>error</code>.</p>
        </section>
<?php
// ======================= ИСХОДНЫЕ ДАННЫЕ =======================
$start_value = -10;    // начальное значение аргумента
$encounting  = 100;     // количество вычисляемых значений
$step        = 1;      // шаг изменения аргумента
$min_value   = -1000;  // минимальное значение функции, после которого вычисления останавливаются
$max_value   = 1000;   // максимальное значение функции, после которого вычисления останавливаются
$type        = 'E';    // тип верстки: 'A', 'B', 'C', 'D' или 'E'
$loop        = 'while';  // вид цикла: 'for', 'while' или 'do' (результат у всех одинаковый)

// Названия типов верстки (выводятся в подвале)
$type_names = array(
    'A' => 'A — простая верстка текстом',
    'B' => 'B — маркированный список',
    'C' => 'C — нумерованный список',
    'D' => 'D — табличная верстка',
    'E' => 'E — блочная верстка'
);

// ======================= ФУНКЦИЯ ВАРИАНТА 6 =======================
//          / x^2 * 0.33 + 4,       при x <= 10
// f(x) =  |  18*x - 3,              при 10 < x < 20
//          \ 1 / (x*0.1 - 2),       при x >= 20
// При делении на ноль (x = 20) возвращается строка 'error'.
function calc($x)
{
    if ($x <= 10) {
        $f = $x * $x * 0.33 + 4;
    } elseif ($x < 20) {
        $f = 18 * $x - 3;
    } else {
        $d = $x * 0.1 - 2;            // знаменатель
        if (abs($d) < 0.000000001) {  // сравнение с нулём с учётом погрешности float
            return 'error';
        }
        $f = 1 / $d;
    }
    return round($f, 3);              // округление до 3 знаков после запятой
}

// Значение функции в допустимых пределах? ('error' вычисления не останавливает)
function in_range($f, $min, $max)
{
    if (!is_numeric($f)) {
        return true;
    }
    return $f < $max && $f >= $min;
}

// ======================= ВЫЧИСЛЕНИЯ =======================
// Результаты копим в массиве $rows: каждая строка — пара [аргумент, значение функции].
// Значение, вышедшее за пределы диапазона, выводится, после него вычисления прекращаются.
$rows = array();
$x = $start_value;

switch ($loop) {
    case 'while':   // цикл с предусловием
        $i = 0;
        $f = 0;
        while ($i < $encounting && (!$i || in_range($f, $min_value, $max_value))) {
            $f = calc($x);
            $rows[] = array(round($x, 6), $f);
            $i++;
            $x += $step;
        }
        break;

    case 'do':      // цикл с постусловием
        $i = 0;
        do {
            $f = calc($x);
            $rows[] = array(round($x, 6), $f);
            $i++;
            $x += $step;
        } while ($i < $encounting && in_range($f, $min_value, $max_value));
        break;

    default:        // цикл со счётчиком + break
        for ($i = 0; $i < $encounting; $i++, $x += $step) {
            $f = calc($x);
            $rows[] = array(round($x, 6), $f);
            if (!in_range($f, $min_value, $max_value)) {
                break;
            }
        }
        break;
}

// ======================= ВЫВОД РЕЗУЛЬТАТОВ =======================
$loop_names = array('for' => 'for (со счётчиком + break)', 'while' => 'while (с предусловием)', 'do' => 'do…while (с постусловием)');
echo '<section class="card">', "\n", '<h2>Параметры вычислений</h2>', "\n", '<dl class="params">', "\n";
echo '<div><dt>Начальное значение x</dt><dd>', $start_value, '</dd></div>', "\n";
echo '<div><dt>Шаг</dt><dd>', $step, '</dd></div>', "\n";
echo '<div><dt>Количество значений</dt><dd>', $encounting, '</dd></div>', "\n";
echo '<div><dt>Минимум функции</dt><dd>', $min_value, '</dd></div>', "\n";
echo '<div><dt>Максимум функции</dt><dd>', $max_value, '</dd></div>', "\n";
echo '<div><dt>Цикл</dt><dd>', isset($loop_names[$loop]) ? $loop_names[$loop] : $loop_names['for'], '</dd></div>', "\n";
echo '</dl>', "\n", '</section>', "\n";

echo '<section class="card">', "\n", '<h2>Значения функции</h2>', "\n";

switch ($type) {
    case 'A':   // простой текст, строки разделены <br>
        foreach ($rows as $n => $row) {
            if ($n > 0) {
                echo '<br>', "\n";
            }
            echo 'f(', $row[0], ')=', $row[1];
        }
        echo "\n";
        break;

    case 'B':   // маркированный список
        echo '<ul>', "\n";
        foreach ($rows as $row) {
            echo '<li>f(', $row[0], ')=', $row[1], '</li>', "\n";
        }
        echo '</ul>', "\n";
        break;

    case 'C':   // нумерованный список
        echo '<ol>', "\n";
        foreach ($rows as $row) {
            echo '<li>f(', $row[0], ')=', $row[1], '</li>', "\n";
        }
        echo '</ol>', "\n";
        break;

    case 'D':   // таблица: № строки, аргумент, значение функции
        echo '<table class="result">', "\n";
        echo '<tr><th>№</th><th>x</th><th>f(x)</th></tr>', "\n";
        foreach ($rows as $n => $row) {
            echo '<tr><td>', $n + 1, '</td><td>', $row[0], '</td><td>', $row[1], '</td></tr>', "\n";
        }
        echo '</table>', "\n";
        break;

    case 'E':   // блоки, расположенные по горизонтали
        echo '<div class="blocks">', "\n";
        foreach ($rows as $row) {
            echo '<div class="block">f(', $row[0], ')=', $row[1], '</div>', "\n";
        }
        echo '</div>', "\n";
        break;

    default:
        echo '<p>Неизвестный тип верстки.</p>', "\n";
        break;
}
echo '</section>', "\n";

// ======================= СТАТИСТИКА =======================
// В статистике участвуют только числовые значения (строки 'error' пропускаются).
$values = array();
foreach ($rows as $row) {
    if (is_numeric($row[1])) {
        $values[] = $row[1];
    }
}

echo '<section class="card">', "\n", '<h2>Статистика</h2>', "\n";
echo '<p>Вычислено значений: ', count($rows), ' из ', $encounting, '</p>', "\n";
if (count($values) > 0) {
    $sum = array_sum($values);
    echo '<div class="stats">', "\n";
    echo '<div class="stat"><span>Максимальное значение</span><strong>', round(max($values), 3), '</strong></div>', "\n";
    echo '<div class="stat"><span>Минимальное значение</span><strong>', round(min($values), 3), '</strong></div>', "\n";
    echo '<div class="stat"><span>Среднее арифметическое</span><strong>', round($sum / count($values), 3), '</strong></div>', "\n";
    echo '<div class="stat"><span>Сумма значений</span><strong>', round($sum, 3), '</strong></div>', "\n";
    echo '</div>', "\n";
} else {
    echo '<p>Нет числовых значений для расчёта статистики.</p>', "\n";
}
echo '</section>', "\n";
?>
        </div>
    </main>
    <footer>
        Тип верстки: <?php echo isset($type_names[$type]) ? $type_names[$type] : htmlspecialchars($type); ?>
    </footer>
</body>
</html>