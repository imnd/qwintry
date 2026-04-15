<?php

use yii\db\Schema;
use yii\db\Migration;

class m160123_095726_add_columns_to_outgoing extends Migration
{
    public function up()
    {
        $this->execute('
            ALTER TABLE `outgoing` ADD COLUMN `deliveryType` VARCHAR(10) NULL AFTER `autoCharge`;
            ALTER TABLE `outgoing` ADD COLUMN `deliveryPickup` VARCHAR(100) NULL AFTER `deliveryType`;
        ');
    }

    public function down()
    {
        $this->execute('
            ALTER TABLE `outgoing` DROP COLUMN `deliveryType`;
            ALTER TABLE `outgoing` DROP COLUMN `deliveryPickup`;
        ');
        return true;
    }
}
