# Тестовый модуль для 1С-Битрикс: курсы валют

Модуль `currency.rates` добавляет сущность курсов валют, создает таблицу `b_currency_rate` и устанавливает два компонента:

- `currency:rates.filter` - фильтр по коду валюты, дате и курсу.
- `currency:rates.list` - список курсов с выбором колонок и постраничной навигацией.

## Установка

1. Скопируйте папку `local/modules/currency.rates` в проект на 1С-Битрикс:
   - `/local/modules/currency.rates`, или
   - `/bitrix/modules/currency.rates`.
2. В админке перейдите в `Marketplace -> Установленные решения`.
3. Найдите модуль `Курсы валют` и нажмите `Установить`.

При установке модуль:

- создает таблицу `b_currency_rate`;
- копирует компоненты в `/bitrix/components/currency/rates.filter` и `/bitrix/components/currency/rates.list`;
- регистрирует модуль `currency.rates`.

При удалении модуль удаляет таблицу и оба установленных компонента.

## Таблица

```sql
b_currency_rate (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(3) NOT NULL,
    date DATETIME NOT NULL,
    course DOUBLE NOT NULL
)
```

ORM-класс: `Currency\Rates\RateTable`.

## Пример добавления записи

```php
\Bitrix\Main\Loader::includeModule('currency.rates');

\Currency\Rates\RateTable::add([
    'CODE' => 'USD',
    'DATE' => new \Bitrix\Main\Type\DateTime(),
    'COURSE' => 92.5,
]);
```

## Пример подключения компонентов

```php
$APPLICATION->IncludeComponent(
    'currency:rates.filter',
    '',
    [
        'FILTER_NAME' => 'currencyFilter',
    ]
);

$APPLICATION->IncludeComponent(
    'currency:rates.list',
    '',
    [
        'FILTER_NAME' => 'currencyFilter',
        'COLUMNS' => ['CODE', 'DATE', 'COURSE'],
        'PAGE_SIZE' => 10,
    ]
);
```

Фильтр должен быть подключен выше списка, если список должен учитывать введенные значения.
