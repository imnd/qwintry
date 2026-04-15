<?php

use yii\db\Schema;
use yii\db\Migration;

class m150311_112105_change_transaction_table extends Migration
{
    public function up()
    {
        $this->addColumn('transaction', 'info', 'TEXT NULL DEFAULT NULL');
    }

    public function down()
    {
        echo "m150311_112105_change_transaction_table cannot be reverted.\n";

        return false;
    }
}
