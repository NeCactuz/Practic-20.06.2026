<?php
//базовые функции
function low_quantity($v) {
    return $v - ($v * 0.5);
}

function high_quantity($v) {
    return $v * 0.5;
}

function medium_quantity($v) {
    return 0;
}

//основной обработчик Зад.1
function proc($d) {
    if ($d < 7) {
        $r = low_quantity($d);
    } elseif ($d > 40) {
        $r = high_quantity($d);
    } elseif ($d == 10) {
        $r = medium_quantity($d);
    } else {
        $r = $d;
    }
    return round($r);
}

//функция подсчета уникальных результатов Зад.2
function uniqCnt($s, $e) {
    if ($s > $e) {
        list($s, $e) = array($e, $s);
    }
    $uniq = [];
    for ($i = $s; $i <= $e; $i++) {
        $uniq[proc($i)] = true;
    }
    return count($uniq);
}

//Зад.3
echo "=== РЕЗУЛЬТАТЫ ===\n\n";

echo "Задача 1 - Демонстрация:\n";
echo "------------------------\n";
$vals = [3, 5, 7, 10, 15, 25, 35, 45, 50];
foreach ($vals as $v) {
    echo "data = $v → res = " . proc($v) . "\n";
}

echo "\nЗадача 2 - Демонстрация:\n";
echo "------------------------\n";
echo "Уникальных от 1 до 10: " . uniqCnt(1, 10) . "\n";

echo "\nЗадача 3 - Расчеты:\n";
echo "-------------------\n";
echo "1) От 1 до 15: " . uniqCnt(1, 15) . "\n";
echo "2) От 3 до 55: " . uniqCnt(3, 55) . "\n";
echo "3) От 9 до 43: " . uniqCnt(9, 43) . "\n";
?>