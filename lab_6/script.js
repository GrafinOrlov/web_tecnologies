// 1. Возведение в степень
function pow(x, n) {
  if (!Number.isInteger(n) || n < 1) {
    throw new Error("n должно быть натуральным числом (1, 2, 3, ...)");
  }
  let result = 1;
  for (let i = 0; i < n; i++) {
    result *= x;
  }
  return result;
}

// 2. Наибольший общий делитель (алгоритм Евклида)
function gcd(a, b) {
  if (!Number.isInteger(a) || !Number.isInteger(b) || a < 0 || b < 0) {
    throw new Error("a и b должны быть целыми неотрицательными числами");
  }
  while (b !== 0) {
    const rest = a % b;
    a = b;
    b = rest;
  }
  return a;
}

// 3. Наименьшая цифра числа
function minDigit(x) {
  if (!Number.isSafeInteger(x) || x < 0) {
    throw new Error("x должно быть целым неотрицательным числом");
  }
  const digits = String(x).split("").map(Number);
  return Math.min(...digits);
}

// 4. Правильные формы слов в зависимости от n
function pluralizeRecords(n) {
  if (!Number.isInteger(n) || n < 0) {
    throw new Error("n должно быть целым неотрицательным числом");
  }
  const mod10 = n % 10;
  const mod100 = n % 100;
  let was, found, record;

  if (mod10 === 1 && mod100 !== 11) {
    // one: 1, 21, 31, ... 101
    was = "была";
    found = "найдена";
    record = "запись";
  } else if (mod10 >= 2 && mod10 <= 4 && (mod100 < 12 || mod100 > 14)) {
    // few: 2–4, 22–24, ...
    was = "было";
    found = "найдено";
    record = "записи";
  } else {
    // many: 0, 5–20, 25–30, ...
    was = "было";
    found = "найдено";
    record = "записей";
  }
  return "В результате выполнения запроса " + was + " " + found + " " + n + " " + record;
}

// 5. Числа Фибоначчи (BigInt: F(1000) не помещается в обычный Number)
function fibb(n) {
  if (!Number.isInteger(n) || n < 0 || n > 1000) {
    throw new Error("n должно быть целым числом от 0 до 1000");
  }
  let prev = 0n;
  let curr = 1n;
  if (n === 0) return prev;
  for (let i = 2; i <= n; i++) {
    const next = prev + curr;
    prev = curr;
    curr = next;
  }
  return curr;
}



// Строгий разбор числа: пустая строка и мусор дают NaN
function parseNumber(id) {
  const text = document.getElementById(id).value.trim().replace(",", ".");
  return text === "" ? NaN : Number(text);
}

function show(id, compute) {
  const box = document.getElementById(id);
  try {
    box.textContent = String(compute());
    box.classList.remove("error");
  } catch (err) {
    box.textContent = "Ошибка: " + err.message;
    box.classList.add("error");
  }
}

function checkNumber(value, name) {
  if (Number.isNaN(value)) {
    throw new Error("введите число в поле «" + name + "»");
  }
  return value;
}

function runAll() {
  show("pow-result", function () {
    const x = checkNumber(parseNumber("pow-x"), "x");
    const n = checkNumber(parseNumber("pow-n"), "n");
    if (n > 1000000) throw new Error("для этой страницы n не больше 1 000 000");
    return "pow(" + x + ", " + n + ") = " + pow(x, n);
  });

  show("gcd-result", function () {
    const a = checkNumber(parseNumber("gcd-a"), "a");
    const b = checkNumber(parseNumber("gcd-b"), "b");
    return "gcd(" + a + ", " + b + ") = " + gcd(a, b);
  });

  show("min-result", function () {
    const x = checkNumber(parseNumber("min-x"), "x");
    return "minDigit(" + x + ") = " + minDigit(x);
  });

  show("plural-result", function () {
    const n = checkNumber(parseNumber("plural-n"), "n");
    return pluralizeRecords(n);
  });

  show("fib-result", function () {
    const n = checkNumber(parseNumber("fib-n"), "n");
    return "fibb(" + n + ") = " + fibb(n);
  });
}

document.getElementById("run").addEventListener("click", runAll);

// Первый запуск с исходными значениями, чтобы результаты были на странице сразу
runAll();
