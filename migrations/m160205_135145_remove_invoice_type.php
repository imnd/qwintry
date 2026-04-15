<?php

use yii\db\Schema;
use yii\db\Migration;

class m160205_135145_remove_invoice_type extends Migration
{
    public function up()
    {
        $this->dropColumn('invoice', 'type');
    }

    public function down()
    {
        $this->addColumn('invoice', 'type', 'varchar(50)');

        return true;
    }
}
