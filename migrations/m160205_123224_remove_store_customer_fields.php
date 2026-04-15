<?php

use yii\db\Schema;
use yii\db\Migration;

class m160205_123224_remove_store_customer_fields extends Migration
{
    public function up()
    {
        $this->dropColumn('store', 'customer_login');
        $this->dropColumn('store', 'customer_signup');
    }

    public function down()
    {
        $this->addColumn('store', 'customer_login', 'tinyint(1)');
        $this->addColumn('store', 'customer_signup', 'tinyint(1)');

        return true;
    }
}
