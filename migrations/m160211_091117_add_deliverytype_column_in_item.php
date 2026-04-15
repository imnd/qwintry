<?php

use yii\db\Schema;
use yii\db\Migration;

class m160211_091117_add_deliverytype_column_in_item extends Migration
{
    public function up()
    {
        $this->execute('
            ALTER TABLE `item` ADD COLUMN `deliveryMethod` VARCHAR(200) NOT NULL AFTER `qty`;
        ');
    }

    public function down()
    {
        $this->execute('
            ALTER TABLE `item` DROP COLUMN `deliveryMethod`;
        ');
        return true;
    }
}
