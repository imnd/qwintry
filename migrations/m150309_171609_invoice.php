<?php

use yii\db\Schema;
use yii\db\Migration;

class m150309_171609_invoice extends Migration
{
    public function up()
    {
        $this->execute("CREATE TABLE `invoice` (
          `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
          `type` VARCHAR(50) NULL,
          `createTime` INT(10) UNSIGNED NULL,
          `updateTime` INT(10) UNSIGNED NULL,
          `shipping` DECIMAL(5,2) UNSIGNED NULL,
          `packing` DECIMAL(5,2) UNSIGNED NULL,
          `materials` DECIMAL(5,2) UNSIGNED NULL,
          `consolidation` DECIMAL(5,2) UNSIGNED NULL,
          `specRequests` DECIMAL(5,2) UNSIGNED NULL,
          `securityTape` DECIMAL(5,2) UNSIGNED NULL,
          `insurance` DECIMAL(5,2) UNSIGNED NULL,
          `storage` DECIMAL(5,2) UNSIGNED NULL,
          `other` DECIMAL(5,2) UNSIGNED NULL,
          `total` DECIMAL(5,2) UNSIGNED NULL,
          `dimensions` VARCHAR(50) NULL,
          `weight` DECIMAL(5,2) UNSIGNED NULL,
          `operatorId` INT(11) UNSIGNED NULL,
          `outgoingId` INT(11) UNSIGNED NULL,
          PRIMARY KEY (`id`));

        ALTER TABLE `outgoing` 
            ADD COLUMN `customerInvoiceId` INT(11) UNSIGNED NULL AFTER `location`,
            ADD COLUMN `storeInvoiceId` INT(11) UNSIGNED NULL AFTER `customerInvoiceId`,
            ADD COLUMN `invoiceTarget` VARCHAR(100) NULL DEFAULT 'store' AFTER `storeInvoiceId`;

        ");


    }

    public function down()
    {
        echo "m150309_171609_invoice cannot be reverted.\n";

        return false;
    }
}
