<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
?>
<form class="currency-filter" method="get">
    <div class="currency-filter__row">
        <label>
            <span>Код валюты</span>
            <input type="text" name="currency_code" maxlength="3" value="<?= htmlspecialcharsbx($arResult['VALUES']['CODE']) ?>">
        </label>
        <label>
            <span>Дата от</span>
            <input type="text" name="currency_date_from" value="<?= htmlspecialcharsbx($arResult['VALUES']['DATE_FROM']) ?>">
        </label>
        <label>
            <span>Дата до</span>
            <input type="text" name="currency_date_to" value="<?= htmlspecialcharsbx($arResult['VALUES']['DATE_TO']) ?>">
        </label>
        <label>
            <span>Курс от</span>
            <input type="number" step="0.0001" name="currency_course_from" value="<?= htmlspecialcharsbx($arResult['VALUES']['COURSE_FROM']) ?>">
        </label>
        <label>
            <span>Курс до</span>
            <input type="number" step="0.0001" name="currency_course_to" value="<?= htmlspecialcharsbx($arResult['VALUES']['COURSE_TO']) ?>">
        </label>
        <button type="submit">Показать</button>
    </div>
</form>
