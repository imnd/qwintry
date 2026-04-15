<?php

use yii\db\Schema;
use yii\db\Migration;

class m150514_201259_autocharge extends Migration
{
    public function up()
    {
        $this->execute("ALTER TABLE `outgoing` ADD COLUMN `autoCharge` TINYINT(1) UNSIGNED NULL DEFAULT 1;");
    }

    public function down()
    {
        echo "m150514_201259_autocharge cannot be reverted.\n";

        return false;
    }
}
