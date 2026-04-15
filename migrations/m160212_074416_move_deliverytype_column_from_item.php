<?php

use yii\db\Schema;
use yii\db\Migration;

class m160212_074416_move_deliverytype_column_from_item extends Migration
{
    public function up()
    {
        $this->dropColumn('item', 'deliveryMethod');
        $this->execute('
            ALTER TABLE `incoming` CHANGE `decl_type` `declType` VARCHAR(10);
            ALTER TABLE `expected_incoming` CHANGE `decl_type` `declType` VARCHAR(10);
            ALTER TABLE `outgoing` ADD COLUMN `declType` VARCHAR(10) NOT NULL AFTER `type`;
        ');
    }

    public function down()
    {
        $this->execute('
            ALTER TABLE `item` ADD COLUMN `deliveryMethod` VARCHAR(10) NOT NULL AFTER `qty`;
            ALTER TABLE `incoming` CHANGE `declType` `decl_type` VARCHAR(10);
            ALTER TABLE `expected_incoming` CHANGE `declType` `decl_type` VARCHAR(10);
        ');
        $this->dropColumn('outgoing', 'declType');

        return true;
    }
}
