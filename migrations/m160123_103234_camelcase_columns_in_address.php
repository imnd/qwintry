<?php

use yii\db\Schema;
use yii\db\Migration;

class m160123_103234_camelcase_columns_in_address extends Migration
{
    public function up()
    {
        $this->execute('
            ALTER TABLE `address` CHANGE COLUMN `lastname` `lastName` varchar(120);
            ALTER TABLE `address` CHANGE COLUMN `firstname` `firstName` varchar(120);
        ');
    }

    public function down()
    {
        $this->execute('
            ALTER TABLE `address` CHANGE COLUMN `firstName` `firstname` varchar(120);
            ALTER TABLE `address` CHANGE COLUMN `lastName` `lastname` varchar(120);
        ');

        return true;
    }
}
