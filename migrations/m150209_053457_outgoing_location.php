<?php

use yii\db\Schema;
use yii\db\Migration;

class m150209_053457_outgoing_location extends Migration
{
    public function up()
    {
        $this->execute("ALTER TABLE `outgoing`  ADD COLUMN `location` VARCHAR(255) NULL;");
    }

    public function down()
    {
        echo "m150209_053457_outgoing_location cannot be reverted.\n";

        return false;
    }
}
