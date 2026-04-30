<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$arComponentParameters = [
    'PARAMETERS' => [
        'FILTER_NAME' => [
            'PARENT' => 'BASE',
            'NAME' => 'Имя глобальной переменной фильтра',
            'TYPE' => 'STRING',
            'DEFAULT' => 'currencyFilter',
        ],
        'COLUMNS' => [
            'PARENT' => 'BASE',
            'NAME' => 'Колонки',
            'TYPE' => 'LIST',
            'MULTIPLE' => 'Y',
            'VALUES' => [
                'ID' => 'ID',
                'CODE' => 'Код валюты',
                'DATE' => 'Дата',
                'COURSE' => 'Курс',
            ],
            'DEFAULT' => ['CODE', 'DATE', 'COURSE'],
        ],
        'PAGE_SIZE' => [
            'PARENT' => 'BASE',
            'NAME' => 'Количество элементов на странице',
            'TYPE' => 'STRING',
            'DEFAULT' => '10',
        ],
        'CACHE_TIME' => ['DEFAULT' => 3600],
    ],
];
