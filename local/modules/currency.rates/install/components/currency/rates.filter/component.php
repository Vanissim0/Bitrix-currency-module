<?php

use Bitrix\Main\Context;
use Bitrix\Main\Type\DateTime;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$arParams['FILTER_NAME'] = preg_replace('/[^A-Za-z0-9_]/', '', (string)($arParams['FILTER_NAME'] ?? 'currencyFilter'));
if ($arParams['FILTER_NAME'] === '') {
    $arParams['FILTER_NAME'] = 'currencyFilter';
}

$request = Context::getCurrent()->getRequest();
$values = [
    'CODE' => trim((string)$request->getQuery('currency_code')),
    'DATE_FROM' => trim((string)$request->getQuery('currency_date_from')),
    'DATE_TO' => trim((string)$request->getQuery('currency_date_to')),
    'COURSE_FROM' => trim((string)$request->getQuery('currency_course_from')),
    'COURSE_TO' => trim((string)$request->getQuery('currency_course_to')),
];

$parseDate = static function (string $value): ?DateTime {
    if ($value === '') {
        return null;
    }

    try {
        return DateTime::createFromUserTime($value);
    } catch (Throwable $exception) {
        return null;
    }
};

$filter = [];
if ($values['CODE'] !== '') {
    $filter['=CODE'] = strtoupper($values['CODE']);
}
$dateFrom = $parseDate($values['DATE_FROM']);
if ($dateFrom !== null) {
    $filter['>=DATE'] = $dateFrom;
}
$dateTo = $parseDate($values['DATE_TO']);
if ($dateTo !== null) {
    $filter['<=DATE'] = $dateTo;
}
if ($values['COURSE_FROM'] !== '' && is_numeric($values['COURSE_FROM'])) {
    $filter['>=COURSE'] = (float)$values['COURSE_FROM'];
}
if ($values['COURSE_TO'] !== '' && is_numeric($values['COURSE_TO'])) {
    $filter['<=COURSE'] = (float)$values['COURSE_TO'];
}

$GLOBALS[$arParams['FILTER_NAME']] = $filter;
$arResult['VALUES'] = $values;
$arResult['FILTER_NAME'] = $arParams['FILTER_NAME'];

$this->includeComponentTemplate();
