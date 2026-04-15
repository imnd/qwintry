<?php

use yii\db\Schema;
use yii\db\Migration;

class m150209_053908_pick_jobs extends Migration
{
    public function up()
    {
        $this->execute("CREATE TABLE `pick_job` (
              `id` INT NOT NULL AUTO_INCREMENT,
              `pickerId` INT NULL,
              `type` VARCHAR(100) NULL,
              `createTime` INT(10) UNSIGNED NULL,
              `completed` TINYINT(1) UNSIGNED NULL DEFAULT 0,
              PRIMARY KEY (`id`));

        CREATE TABLE `pick_item` (
          `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
          `jobId` INT UNSIGNED NOT NULL,
          `relatedId` INT UNSIGNED NULL,
          `relatedType` VARCHAR(105) NULL,
          `picked` TINYINT(1) UNSIGNED NULL DEFAULT 0,
          `cell` VARCHAR(255) NULL,
          PRIMARY KEY (`id`));

        ALTER TABLE `pick_item` ADD INDEX `job` (`jobId` ASC);

    
        ");
    }

    public function down()
    {
        echo "m150209_053908_pick_jobs cannot be reverted.\n";

        return false;
    }
}
