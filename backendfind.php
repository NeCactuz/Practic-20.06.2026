<?php

// Пример данных (более 100 элементов)
$data = [
    'category1' => [
        'price' => 100,
        'name' => 'Apple'
    ],
    'category2' => [
        'price' => 200,
        'name' => 'Banana'
    ],
    'category3' => [
        'price' => 150,
        'name' => 'Apple' // Дубликат по name для проверки
    ],
    'category4' => [
        'price' => 300,
        'name' => 'Orange'
    ],
];

function searchData($data, $searchParams) {
    $result = [];
    $keys = [];
    
    foreach ($data as $category => $item) {
        $found = false;
        
        foreach ($searchParams as $param) {
            if (isset($item[$param]) && !empty($item[$param])) {
                // проверка есть ли уже такой элемент
                $key = $category . '_' . $item['price'] . '_' . $item['name'];
                if (!in_array($key, $keys)) {
                    $found = true;
                    break;
                }
            }
        }
        
        if ($found) {
            $keys[] = $category . '_' . $item['price'] . '_' . $item['name'];
            $result[$category] = $item;
        }
    }
    
    return $result;
}

// пример использования
$searchParams = ['price', 'name'];
$result = searchData($data, $searchParams);
print_r($result);

?>