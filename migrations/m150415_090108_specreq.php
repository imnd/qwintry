<?php

use yii\db\Schema;
use yii\db\Migration;

class m150415_090108_specreq extends Migration
{
    public function up()
    {
        $this->execute("ALTER TABLE `spec_request`
        ADD COLUMN `createTime` INT(10) UNSIGNED NOT NULL;
        ALTER TABLE `spec_request`
        ADD COLUMN `updateTime` INT(10) UNSIGNED NOT NULL;");
    }

    public function down()
    {
        echo "m150415_090108_specreq cannot be reverted.\n";

        return false;
    }
}
