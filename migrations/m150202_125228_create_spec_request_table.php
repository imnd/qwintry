<?php

use yii\db\Schema;
use yii\db\Migration;

class m150202_125228_create_spec_request_table extends Migration
{
    public function up()
    {
        $sql = "
        CREATE TABLE IF NOT EXISTS `spec_request` (
            `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `customerNotes` TEXT NULL DEFAULT NULL,
            `relatedType` VARCHAR(200) NOT NULL,
            `relatedId` INT(10) UNSIGNED NOT NULL,
            `type` ENUM('dimensions','photo','photo_coupons','photo_invoice','photo_label','check','repack','send_back','send_back_part','check_weight','divide','remove','misc') NOT NULL,
            `status` ENUM('active','canceled','completed') NOT NULL DEFAULT 'active',
            `notes` TEXT NULL DEFAULT NULL,
            `handling` TINYINT(1) UNSIGNED NOT NULL,
            `charge` INT(10) UNSIGNED NULL DEFAULT NULL,
            `operatorId` INT(10) UNSIGNED NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            INDEX `fk_spec_request_related` (`relatedType` ASC, `relatedId` ASC),
            INDEX `fk_spec_request_operator_idx` (`operatorId` ASC),
            INDEX `fk_spec_request_status_idx` (`status` ASC),
            CONSTRAINT `fk_spec_request_operator`
            FOREIGN KEY (`operatorId`) REFERENCES `user` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION)
        ENGINE = InnoDB
        DEFAULT CHARACTER SET = utf8;
        ";
        $this->execute($sql);
    }

    public function down()
    {
        $this->execute("DROP TABLE `spec_request`;");
    }
}
