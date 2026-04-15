<?php

use yii\db\Schema;
use yii\db\Migration;

class m160126_110440_add_passportAddress_field_to_address extends Migration
{
    public function up()
    {
        $this->execute('
            ALTER TABLE `address` ADD COLUMN `passportAddress` VARCHAR(100) NULL AFTER `passportCountry`;
        ');
    }

    public function down()
    {
        $this->execute('
            ALTER TABLE `address` DROP COLUMN `passportAddress`;
        ');
        return true;
    }
}
