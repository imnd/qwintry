<?php

use yii\db\Schema;
use yii\db\Migration;

class m150117_194631_transaction extends Migration
{
    public function up()
    {
        $this->execute("ALTER TABLE `transaction`
        ADD COLUMN `current_user_id` INT(11) UNSIGNED NOT NULL ; ALTER TABLE `store`
        CHANGE COLUMN `balance` `balance` DECIMAL(10,2) NOT NULL DEFAULT '0.00' ; ALTER TABLE `user`
        CHANGE COLUMN `balance` `balance` DECIMAL(10,2) NULL DEFAULT NULL ;");
    }

    public function down()
    {
        echo "m150117_194631_transaction cannot be reverted.\n";

        return false;
    }
}
