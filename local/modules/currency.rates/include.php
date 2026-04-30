<?php

use Bitrix\Main\Loader;

Loader::registerAutoLoadClasses(
    'currency.rates',
    [
        'Currency\Rates\RateTable' => 'lib/rate.php',
    ]
);
