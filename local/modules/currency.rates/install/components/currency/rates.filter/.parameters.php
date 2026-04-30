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
    ],
];
