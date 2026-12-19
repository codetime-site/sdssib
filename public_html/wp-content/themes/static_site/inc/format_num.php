<?php 
function formatPhone($phone)
{
    // 1. Приводим число к строке и удаляем всё, кроме цифр
    $digits = preg_replace('/\D/', '', (string) $phone);

    // 2. Если номер из 10 цифр (без 7 или 8 в начале, например 9862588585) — добавляем 7
    if (strlen($digits) === 10) {
        $digits = '7' . $digits;
        // return $digits . "2";
    }

    // 3. Если 11 цифр и начинается с 8 — меняем первую 8 на 7
    if (strlen($digits) === 11 && $digits[0] === '8') {
        $digits = '7' . substr($digits, 1);
        // return $digits . '1';
    }

    // 4. Добавляем плюсик, скобки и тире
    return preg_replace(
        '/^7(\d{3})(\d{3})(\d{2})(\d{2})$/',
        '+7 ($1) $2-$3-$4',
        $digits
    );
}
