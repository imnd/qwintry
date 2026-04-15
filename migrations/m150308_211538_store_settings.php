<?php

use yii\db\Schema;
use yii\db\Migration;

class m150308_211538_store_settings extends Migration
{
    public function up()
    {
        $this->execute("ALTER TABLE `store` 
            ADD COLUMN `settings` LONGBLOB NULL");
    }

    public function down()
    {
        echo "m150308_211538_store_settings cannot be reverted.\n";

        return false;
    }
}
