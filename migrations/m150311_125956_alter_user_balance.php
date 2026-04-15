<?php

use yii\db\Schema;
use yii\db\Migration;

class m150311_125956_alter_user_balance extends Migration
{
    public function up()
    {
        $this->alterColumn('user', 'balance', "decimal(10,2) NOT NULL DEFAULT '0.00'");
    }

    public function down()
    {
        echo "m150311_125956_alter_user_balance cannot be reverted.\n";

        return false;
    }
}
