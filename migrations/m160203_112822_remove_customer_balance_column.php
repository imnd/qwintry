<?php

use yii\db\Schema;
use yii\db\Migration;

class m160203_112822_remove_customer_balance_column extends Migration
{
    public function up()
    {
        $this->dropColumn('store', 'customer_balance');
    }

    public function down()
    {
        $this->addColumn('store', 'customer_balance', 'tinyint(1)');

        return true;
    }
}
