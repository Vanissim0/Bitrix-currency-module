<?php

namespace Currency\Rates;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\FloatField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\StringField;
use Bitrix\Main\ORM\Fields\Validators\LengthValidator;

Loc::loadMessages(__FILE__);

class RateTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'b_currency_rate';
    }

    public static function getMap(): array
    {
        return [
            new IntegerField('ID', [
                'column_name' => 'id',
                'primary' => true,
                'autocomplete' => true,
                'title' => Loc::getMessage('CURRENCY_RATES_RATE_ENTITY_ID_FIELD'),
            ]),
            new StringField('CODE', [
                'column_name' => 'code',
                'required' => true,
                'validation' => [__CLASS__, 'validateCode'],
                'title' => Loc::getMessage('CURRENCY_RATES_RATE_ENTITY_CODE_FIELD'),
            ]),
            new DatetimeField('DATE', [
                'column_name' => 'date',
                'required' => true,
                'title' => Loc::getMessage('CURRENCY_RATES_RATE_ENTITY_DATE_FIELD'),
            ]),
            new FloatField('COURSE', [
                'column_name' => 'course',
                'required' => true,
                'title' => Loc::getMessage('CURRENCY_RATES_RATE_ENTITY_COURSE_FIELD'),
            ]),
        ];
    }

    public static function validateCode(): array
    {
        return [
            new LengthValidator(1, 3),
        ];
    }
}
