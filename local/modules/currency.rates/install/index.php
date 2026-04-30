<?php

use Bitrix\Main\Application;
use Bitrix\Main\IO\Directory;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;

Loc::loadMessages(__FILE__);

class currency_rates extends CModule
{
    public $MODULE_ID = 'currency.rates';
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME;
    public $MODULE_DESCRIPTION;
    public $PARTNER_NAME;
    public $PARTNER_URI;

    public function __construct()
    {
        $arModuleVersion = [];
        include __DIR__ . '/version.php';

        $this->MODULE_VERSION = $arModuleVersion['VERSION'] ?? '1.0.0';
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'] ?? '2026-04-30';
        $this->MODULE_NAME = Loc::getMessage('CURRENCY_RATES_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('CURRENCY_RATES_MODULE_DESCRIPTION');
        $this->PARTNER_NAME = Loc::getMessage('CURRENCY_RATES_PARTNER_NAME');
        $this->PARTNER_URI = Loc::getMessage('CURRENCY_RATES_PARTNER_URI');
    }

    public function DoInstall(): void
    {
        global $APPLICATION;

        try {
            $this->InstallDB();
            $this->InstallFiles();
            ModuleManager::registerModule($this->MODULE_ID);
        } catch (Throwable $exception) {
            $APPLICATION->ThrowException($exception->getMessage());
        }
    }

    public function DoUninstall(): void
    {
        global $APPLICATION;

        try {
            $this->UnInstallFiles();
            $this->UnInstallDB();
            ModuleManager::unRegisterModule($this->MODULE_ID);
        } catch (Throwable $exception) {
            $APPLICATION->ThrowException($exception->getMessage());
        }
    }

    public function InstallDB(): bool
    {
        global $DB;

        $errors = $DB->RunSQLBatch($this->getModulePath() . '/install/db/mysql/install.sql');
        if (!empty($errors)) {
            throw new RuntimeException(implode(PHP_EOL, $errors));
        }

        return true;
    }

    public function UnInstallDB(): bool
    {
        global $DB;

        $errors = $DB->RunSQLBatch($this->getModulePath() . '/install/db/mysql/uninstall.sql');
        if (!empty($errors)) {
            throw new RuntimeException(implode(PHP_EOL, $errors));
        }

        return true;
    }

    public function InstallFiles(): bool
    {
        CopyDirFiles(
            $this->getModulePath() . '/install/components',
            Application::getDocumentRoot() . '/bitrix/components',
            true,
            true
        );

        return true;
    }

    public function UnInstallFiles(): bool
    {
        Directory::deleteDirectory(Application::getDocumentRoot() . '/bitrix/components/currency/rates.filter');
        Directory::deleteDirectory(Application::getDocumentRoot() . '/bitrix/components/currency/rates.list');

        return true;
    }

    private function getModulePath(): string
    {
        return dirname(__DIR__);
    }
}
