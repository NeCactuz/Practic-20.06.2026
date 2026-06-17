<?php

$data = [
    'category' => [
        'one' => [
            'priority' => '3',
            'views' => [
                'user_count' => 345,
                'bot_count' => 9392
            ]
        ],
        'two' => [
            'priority' => '1',
            'views' => [
                'user_count' => 123222,
                'bot_count' => 99
            ]
        ],
        'three' => [
            'priority' => '2',
            'views' => [
                'user_count' => 23,
                'bot_count' => 1
            ]
        ],
    ]
];

//максимальный bot_count
$maxBotCount = 0;
foreach ($data['category'] as $item) {
    if ($item['views']['bot_count'] > $maxBotCount) {
        $maxBotCount = $item['views']['bot_count'];
    }
}
echo "максимальный bot_count: " . $maxBotCount . "\n";

// минимальный bot_count
$minBotCount = PHP_INT_MAX;
foreach ($data['category'] as $item) {
    if ($item['views']['bot_count'] < $minBotCount) {
        $minBotCount = $item['views']['bot_count'];
    }
}
echo "минимальный bot_count: " . $minBotCount . "\n";

// все значения user_count и bot_count по priority
$items = [];
foreach ($data['category'] as $key => $item) {
    $items[] = [
        'key' => $key,
        'priority' => (int)$item['priority'],
        'user_count' => $item['views']['user_count'],
        'bot_count' => $item['views']['bot_count']
    ];
}

// сортировка по priority
usort($items, function($a, $b) {
    return $a['priority'] - $b['priority'];
});

echo "значения user_count и bot_count в порядке ASC по priority:\n";
foreach ($items as $item) {
    echo "категория: {$item['key']}, Priority: {$item['priority']}, User: {$item['user_count']}, Bot: {$item['bot_count']}\n";
}

?>