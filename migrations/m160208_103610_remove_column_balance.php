<?php

use yii\db\Schema;
use yii\db\Migration;

class m160208_103610_remove_column_balance extends Migration
{
    public function up()
    {
        $this->dropColumn('user', 'balance');
    }

    public function down()
    {
        $this->addColumn('user', 'balance', 'decimal(10, 2)');

        return true;
    }
}
