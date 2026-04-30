<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
?>
<div class="currency-list">
    <table class="currency-list__table">
        <thead>
            <tr>
                <?php foreach ($arResult['COLUMNS'] as $column): ?>
                    <th><?= htmlspecialcharsbx($arResult['COLUMN_TITLES'][$column]) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($arResult['ROWS'])): ?>
                <?php foreach ($arResult['ROWS'] as $row): ?>
                    <tr>
                        <?php foreach ($arResult['COLUMNS'] as $column): ?>
                            <td>
                                <?php
                                $value = $row[$column] ?? '';
                                if ($column === 'DATE' && $value instanceof \Bitrix\Main\Type\DateTime) {
                                    $value = $value->toString();
                                }
                                ?>
                                <?= htmlspecialcharsbx((string)$value) ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?= count($arResult['COLUMNS']) ?>">Курсы не найдены</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php
    $APPLICATION->IncludeComponent(
        'bitrix:main.pagenavigation',
        '',
        [
            'NAV_OBJECT' => $arResult['NAV_OBJECT'],
            'SEF_MODE' => 'N',
        ],
        false
    );
    ?>
</div>
