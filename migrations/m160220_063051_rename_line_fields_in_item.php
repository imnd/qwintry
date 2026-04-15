<?php

use yii\db\Schema;
use yii\db\Migration;

class m160220_063051_rename_line_fields_in_item extends Migration
{
    public function up()
    {
        $this->execute('
            ALTER TABLE `item` CHANGE `line_value` `totalValue` decimal(7, 2);
            ALTER TABLE `item` CHANGE `line_weight` `totalWeight` decimal(5, 2);
        ');
    }

    public function down()
    {
        $this->execute('
            ALTER TABLE `item` CHANGE `totalValue` `line_value` decimal(7, 2);
            ALTER TABLE `item` CHANGE `totalWeight` `line_weight` decimal(5, 2);
        ');

        return true;
    }
}
