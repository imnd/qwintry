<?php

use yii\db\Schema;
use yii\db\Migration;

class m150125_224231_user_external_id extends Migration
{
    public function up()
    {
        $this->execute("ALTER TABLE `user` ADD COLUMN `external_id` VARCHAR(250) NULL AFTER `balance`;");
    }

    public function down()
    {
        echo "m150125_224231_user_external_id cannot be reverted.\n";

        return false;
    }
}
