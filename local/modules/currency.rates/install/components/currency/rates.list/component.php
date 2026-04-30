<?php

use Bitrix\Main\Loader;
use Bitrix\Main\UI\PageNavigation;
use Currency\Rates\RateTable;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

if (!Loader::includeModule('currency.rates')) {
    ShowError('Модуль currency.rates не установлен');
    return;
}

$availableColumns = [
    'ID' => 'ID',
    'CODE' => 'Код валюты',
    'DATE' => 'Дата',
    'COURSE' => 'Курс',
];

$columns = (array)($arParams['COLUMNS'] ?? ['CODE', 'DATE', 'COURSE']);
$columns = array_values(array_intersect($columns, array_keys($availableColumns)));
if (empty($columns)) {
    $columns = ['CODE', 'DATE', 'COURSE'];
}

$filterName = preg_replace('/[^A-Za-z0-9_]/', '', (string)($arParams['FILTER_NAME'] ?? 'currencyFilter'));
$filter = [];
if ($filterName !== '' && isset($GLOBALS[$filterName]) && is_array($GLOBALS[$filterName])) {
    $filter = $GLOBALS[$filterName];
}

$pageSize = max(1, (int)($arParams['PAGE_SIZE'] ?? 10));
$navigation = new PageNavigation('currency-rates');
$navigation->allowAllRecords(false)
    ->setPageSize($pageSize)
    ->initFromUri();

$result = RateTable::getList([
    'select' => $columns,
    'filter' => $filter,
    'order' => ['DATE' => 'DESC', 'ID' => 'DESC'],
    'limit' => $navigation->getLimit(),
    'offset' => $navigation->getOffset(),
    'count_total' => true,
]);

$navigation->setRecordCount($result->getCount());

$rows = [];
while ($row = $result->fetch()) {
    $rows[] = $row;
}

$arResult['ROWS'] = $rows;
$arResult['COLUMNS'] = $columns;
$arResult['COLUMN_TITLES'] = $availableColumns;
$arResult['NAV_OBJECT'] = $navigation;

$this->includeComponentTemplate();
