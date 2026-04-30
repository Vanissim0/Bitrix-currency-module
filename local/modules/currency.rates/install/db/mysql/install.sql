CREATE TABLE IF NOT EXISTS `b_currency_rate` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(3) NOT NULL,
    `date` DATETIME NOT NULL,
    `course` DOUBLE NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `ix_currency_rate_code` (`code`),
    INDEX `ix_currency_rate_date` (`date`)
);
