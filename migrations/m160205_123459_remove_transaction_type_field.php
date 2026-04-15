<?php

use yii\db\Schema;
use yii\db\Migration;

class m160205_123459_remove_transaction_type_field extends Migration
{
    public function up()
    {
        $this->dropColumn('transaction', 'type');
    }

    public function down()
    {
        $this->addColumn('transaction', 'type', 'varchar(50)');

        return true;
    }
}
