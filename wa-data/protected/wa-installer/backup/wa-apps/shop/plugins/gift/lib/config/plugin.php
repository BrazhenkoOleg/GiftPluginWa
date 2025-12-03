<?php

return [
    'name'        => 'Подарок для вас',
    'description' => 'Страница, на которой пользователь может получить случайный подарок.',
    'img'          => 'img/gift.logo.png',
    'version'     => '1.0.0',
    'vendor'      => 'Brazhenko Oleg',
    'frontend'    => true,
    'handlers'    => [],
    'settings'    => [
        'product_ids' => [
            'value' => '',
            'title' => 'ID товаров для подарка',
            'description' => 'Введите ID товаров через запятую',
            'control_type' => waHtmlControl::INPUT,
        ],
    ],
];
